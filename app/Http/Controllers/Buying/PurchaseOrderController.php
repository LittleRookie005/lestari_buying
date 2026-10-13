<?php
namespace App\Http\Controllers\Buying;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB as FacadesDB;
use App\Mail\GeneralMail;

use App\Helpers\StatusTracker;

class PurchaseOrderController extends Controller
{
    private function SetReturn($success, $message, $data, $error){
        return compact('success', 'message', 'data', 'error');
    }

    // ── Index: daftar PO yang sudah dibuat ─────────────────────
    public function index(){
        $level      = strtolower(session('LevelUser') ?? '');
        $viewOnly   = \App\Helpers\ModuleAccess::isViewOnly($level, 'PO');
        $isApprover = \App\Helpers\ModuleAccess::isApprover($level, 'PO');
        if ($viewOnly && !request()->has('open')) {
            return redirect('/');
        }

        $dataPO = FacadesDB::select("
            SELECT
                PO.ID,
                PO.SW                                           CodePO,
                IFNULL(PO.Supplier, '-')                        Supplier,
                DATE_FORMAT(PO.TransDate, '%d %M %Y')           TransDate,
                COUNT(POI.Ordinal)                              TotalItem,
                IFNULL(SUM(POI.Total), 0)                       GrandTotal,
                PO.Status                                       StatusPO,
                IFNULL(PO.ReqTechnician, '')                    ReqTechnician
            FROM
                purchaseorder PO
                LEFT JOIN purchaseorderitem POI ON PO.ID = POI.IDM
            WHERE
                PO.Active <> 'C'
            GROUP BY
                PO.ID
            ORDER BY
                PO.ID DESC
        ");

        return view('Buying.PurchaseOrder.index', compact('dataPO', 'viewOnly', 'isApprover'));
    }

    // ── Form create PO kosong ──────────────────────────────────
    public function create(){
        // Approver akunting hanya boleh approve, tidak boleh membuat PO.
        if (\App\Helpers\ModuleAccess::isApprover(strtolower(session('LevelUser') ?? ''), 'PO')) {
            return response()->json($this->SetReturn(false, __('messages.no_permission'), null, null), 403);
        }
        $listuom         = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type IN ('U','V','W')");
        $listcurrency    = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type = 'C'");
        $listpaymentterm = FacadesDB::select("SELECT ID, DescriptionEN FROM paymenttermm");

        $Header = (object) [
            'idPO'         => null,
            'SW'           => null,
            'TransDate'    => date('Y-m-d'),
            'DeliveryDate' => date('Y-m-d', strtotime('+30 days')),
            'Supplier'     => 'PT. Cinyie Jewellry Equipment Indonesia',
            'Currency'     => '26',
            'ExchangeRate' => '',
            'PaymentTerm'  => '',
            'Remarks'      => '',
            'StatusPO'     => null,
            'Type'         => '',
            'ReqTechnician'=> '',
            'ApprovedBy'   => '',
            'UserName'     => session('UserEntry'),
        ];

        $items      = [];
        $countItems = 0;
        $mode       = 'create';

        $viewOnly    = \App\Helpers\ModuleAccess::isViewOnly(strtolower(session('LevelUser') ?? ''), 'PO');
        $isApprover  = \App\Helpers\ModuleAccess::isApprover(strtolower(session('LevelUser') ?? ''), 'PO');
        $canApprove  = \App\Helpers\ModuleAccess::canApprove(strtolower(session('LevelUser') ?? ''), 'PO');
        $returnHTML  = view('Buying.PurchaseOrder.show', compact(
            'Header', 'items', 'listuom', 'listcurrency',
            'countItems', 'mode', 'listpaymentterm', 'viewOnly', 'isApprover', 'canApprove'
        ))->render();

        return response()->json(
            $this->SetReturn(true, __('messages.success'), ['html' => $returnHTML], null)
        );
    }

    // ── Show: load form PO yang sudah ada (by id_po) ───────────
    public function show(Request $request){
        $id_po = $request->id_po;

        $listuom         = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type IN ('U','V','W')");
        $listcurrency    = FacadesDB::select("SELECT ID, SW, Description FROM unit WHERE Type = 'C'");
        $listpaymentterm = FacadesDB::select("SELECT ID, DescriptionEN FROM paymenttermm");

        $Header = FacadesDB::selectOne("
            SELECT
                PO.ID                                                   idPO,
                PO.SW                                                   SW,
                DATE_FORMAT(PO.TransDate, '%Y-%m-%d')                   TransDate,
                DATE_FORMAT(PO.DeliveryDate, '%Y-%m-%d')                DeliveryDate,
                IFNULL(PO.Supplier, '')                                 Supplier,
                IFNULL(PO.PaymentTerm, '')                              PaymentTerm,
                IFNULL(PO.Currency, '')                                 Currency,
                IFNULL(PO.ExchangeRate, '')                             ExchangeRate,
                IFNULL(PO.Remarks, '')                                  Remarks,
                PO.Status                                               StatusPO,
                IFNULL(PO.Type, '')                                     Type,
                IFNULL(PO.ReqTechnician, '')                            ReqTechnician,
                IFNULL(PO.ApprovedBy, '')                               ApprovedBy,
                PO.UserName,
                DATE_FORMAT(PO.EntryDate, '%d %M %Y')                   EntryDate
            FROM purchaseorder PO
            WHERE PO.ID = ?
        ", [$id_po]);

        if (!$Header) {
            return response()->json($this->SetReturn(false, __('messages.po_not_found'), null, null), 404);
        }

        // Dokumen Request Teknisi yang sudah dibuat supplier untuk PO ini (bila ada),
        // supaya buyer bisa langsung membukanya dari form PO.
        $Header->TechnicianRequest = FacadesDB::selectOne("
            SELECT ID, SW, Status FROM technicianrequest
            WHERE LinkPO = ? AND Active <> 'C' LIMIT 1
        ", [$id_po]);

        // $mode = match ($Header->StatusPO ?? null) {
        //     'Draft' => 'view',
        //     'Sent'  => 'sent',
        //     default => 'view',
        // };

        // Alur PO tanpa approval: create -> Draft (view) -> Sent.
        $mode = match (true) {
            empty($Header->StatusPO)      => 'create',
            $Header->StatusPO === 'Draft' => 'view',
            default                       => 'sent',
        };

        $items = FacadesDB::select("
            SELECT
                POI.Ordinal,
                POI.Product,
                POI.ProductChinese,
                POI.Qty,
                POI.Price,
                POI.Total,
                POI.Supplier,
                POI.Note,
                POI.LinkID,
                POI.LinkOrd,
                UC.SW       CurrencySW,
                UC.ID       CurrencyID,
                UU.SW       UnitSW,
                UU.ID       UnitID,
                PII.Photo   PhotoPI,
                SOD.Photo   PhotoSupplier
            FROM
                purchaseorderitem POI
                JOIN unit UC ON POI.Currency = UC.ID
                JOIN unit UU ON POI.Unit = UU.ID
                LEFT JOIN quotationitem QI            ON POI.LinkID = QI.IDM AND POI.LinkOrd = QI.Ordinal
                LEFT JOIN requestquotationitem RFQI   ON QI.LinkID  = RFQI.IDM AND QI.LinkOrd = RFQI.Ordinal
                LEFT JOIN supplierofferitemdetail SOD ON RFQI.LinkID = SOD.LinkID AND RFQI.LinkOrd = SOD.LinkOrd AND RFQI.LinkDetail = SOD.Ordinal
                LEFT JOIN supplierofferitem SOI       ON SOD.LinkID = SOI.IDM AND SOD.LinkOrd = SOI.Ordinal
                LEFT JOIN purchaseinquiryitem PII     ON SOI.LinkID = PII.IDM AND SOI.LinkOrd = PII.Ordinal
            WHERE
                POI.IDM = ?
            ORDER BY
                POI.Ordinal
        ", [$id_po]);

        $countItems = count($items);

        $viewOnly    = \App\Helpers\ModuleAccess::isViewOnly(strtolower(session('LevelUser') ?? ''), 'PO');
        $isApprover  = \App\Helpers\ModuleAccess::isApprover(strtolower(session('LevelUser') ?? ''), 'PO');
        $canApprove  = \App\Helpers\ModuleAccess::canApprove(strtolower(session('LevelUser') ?? ''), 'PO');
        $returnHTML  = view('Buying.PurchaseOrder.show', compact(
            'Header', 'items', 'listuom', 'listcurrency',
            'countItems', 'mode', 'listpaymentterm', 'viewOnly', 'isApprover', 'canApprove'
        ))->render();

        return response()->json(
            $this->SetReturn(true, __('messages.success'), ['html' => $returnHTML], null)
        );
    }

    // ── Daftar quotation items yang bisa dipilih (modal Get Items) ─
    public function availableItems(Request $request){
        $q     = trim($request->get('q', ''));
        $debug = $request->boolean('debug');
        // PO yang sedang diedit: itemnya tetap dikirim agar bisa dipilih ulang
        // bila barisnya dihapus dari layar. Saat create -> 0 (tidak ada).
        $currentPO = (int) ($request->get('current_po') ?: 0);
 
        // Sumber Get Items = hasil ALOKASI AKUNTING (quotationallocation) yang sudah
        // Submitted. Tiap item quotation membawa porsi Internal (NON PT) (Y) & Eksternal (N) (PT).
        // Sisa per tipe = alokasi tipe itu - qty yang sudah dipesan PO lain tipe sama.
        $rows = FacadesDB::select("
            SELECT
                QI.IDM                                          IDQuot,
                QI.Ordinal                                      OrdQuot,
                Q.RefNo                                         RefNo,
                CONCAT('QUO/', PI.SWYear, '/', LPAD(PI.SWMonth,2,'0'), '/', LPAD(PI.SWOrdinal,3,'0')) CodeQuo,
                QI.Product,
                QI.ProductChinese,
                QI.Price,
                QI.Supplier,
                QI.Note,
                QI.LinkID,
                QI.LinkOrd,
                QI.Unit                                         UnitID,
                QI.Currency                                     CurrencyID,
                UU.SW                                           UnitSW,
                UC.SW                                           CurrencySW,
                PII.Photo                                       PhotoPI,
                SOD.Photo                                       PhotoSupplier,
                /* Alokasi akunting (Submitted) per tipe */
                IFNULL((SELECT A.Qty FROM quotationallocation A
                        WHERE A.QuotID=QI.IDM AND A.QuotOrd=QI.Ordinal AND A.Type='Y' AND A.Status='Submitted'),0) AllocInternal,
                IFNULL((SELECT A.Qty FROM quotationallocation A
                        WHERE A.QuotID=QI.IDM AND A.QuotOrd=QI.Ordinal AND A.Type='N' AND A.Status='Submitted'),0) AllocExternal,
                /* Sudah dipesan PO LAIN (selain PO yang sedang diedit) per tipe */
                (SELECT IFNULL(SUM(POX.Qty),0) FROM purchaseorderitem POX
                    JOIN purchaseorder POH ON POX.IDM=POH.ID
                    WHERE POX.LinkID=QI.IDM AND POX.LinkOrd=QI.Ordinal AND POH.Type='Y'
                      AND POH.ID<>? AND (POH.Active IS NULL OR POH.Active<>'X')) OrderedInternal,
                (SELECT IFNULL(SUM(POX.Qty),0) FROM purchaseorderitem POX
                    JOIN purchaseorder POH ON POX.IDM=POH.ID
                    WHERE POX.LinkID=QI.IDM AND POX.LinkOrd=QI.Ordinal AND POH.Type='N'
                      AND POH.ID<>? AND (POH.Active IS NULL OR POH.Active<>'X')) OrderedExternal
            FROM
                quotationitem QI
                JOIN quotation Q                      ON QI.IDM = Q.ID
                JOIN purchaseinquiry PI               ON Q.RefNo = PI.SW
                JOIN unit UU                          ON QI.Unit = UU.ID
                JOIN unit UC                          ON QI.Currency = UC.ID
                LEFT JOIN requestquotationitem RFQI   ON QI.LinkID  = RFQI.IDM AND QI.LinkOrd = RFQI.Ordinal
                LEFT JOIN supplierofferitemdetail SOD ON RFQI.LinkID = SOD.LinkID AND RFQI.LinkOrd = SOD.LinkOrd AND RFQI.LinkDetail = SOD.Ordinal
                LEFT JOIN supplierofferitem SOI       ON SOD.LinkID = SOI.IDM AND SOD.LinkOrd = SOI.Ordinal
                LEFT JOIN purchaseinquiryitem PII     ON SOI.LinkID = PII.IDM AND SOI.LinkOrd = PII.Ordinal
            WHERE
                Q.Active = 'P'
                AND EXISTS (SELECT 1 FROM quotationallocation A
                            WHERE A.QuotID=QI.IDM AND A.QuotOrd=QI.Ordinal AND A.Status='Submitted')
            ORDER BY
                QI.IDM DESC, QI.Ordinal
        ", [$currentPO, $currentPO]);

        // Mode debug: kembalikan semua baris apa adanya untuk diperiksa
        if ($debug) {
            return response()->json($this->SetReturn(true, 'DEBUG', [
                'current_po' => $currentPO,
                'total_rows' => count($rows),
                'rows'       => $rows,
            ], null));
        }

        // Sisa per tipe = alokasi - dipesan PO lain. Tampilkan item selama masih ada
        // sisa di salah satu tipe. QtyInternal/QtyExternal = sisa yang boleh ditarik.
        $result = [];
        foreach ($rows as $r) {
            $remInt = (float) $r->AllocInternal - (float) $r->OrderedInternal;
            $remExt = (float) $r->AllocExternal - (float) $r->OrderedExternal;
            if ($remInt <= 0 && $remExt <= 0) {
                continue;
            }
            $r->QtyInternal = max(0, $remInt);
            $r->QtyExternal = max(0, $remExt);
            $r->Qty         = $r->QtyInternal + $r->QtyExternal;  // total sisa (info)
            if ($q !== '') {
                $hay = strtolower($r->Product . ' ' . $r->ProductChinese . ' ' .
                                  $r->Supplier . ' ' . $r->CodeQuo . ' ' . $r->RefNo);
                if (strpos($hay, strtolower($q)) === false) {
                    continue;
                }
            }
            $result[] = $r;
        }

        return response()->json($this->SetReturn(true, __('messages.success'), ['items' => $result], null));
    }

    // ── Save: simpan / update draft ────────────────────────────
    public function store(Request $request){
        // Approver akunting hanya boleh approve, tidak boleh membuat/mengubah PO.
        if (\App\Helpers\ModuleAccess::isApprover(strtolower(session('LevelUser') ?? ''), 'PO')) {
            return response()->json($this->SetReturn(false, __('messages.no_permission'), null, null), 403);
        }

        $payload = $request->json()->all();
        $idPO    = $payload['id_po'] ?? null;

        if (empty($payload['items'])) {
            return response()->json(
                $this->SetReturn(false, __('messages.at_least_one_item'), null, null), 422
            );
        }

        $required = [
            'trans_date'    => __('labels.po_date'),
            'currency'      => __('labels.currency'),
            'exchangerate'  => __('labels.exchange_rate'),
            'supplier'      => __('labels.supplier'),
            'payment_terms' => __('labels.payment_terms'),
        ];

        $errors = [];

        foreach ($required as $field => $label) {
            if (empty($payload[$field])) {
                $errors[] = $label;
            }
        }

        if (!empty($errors)) {
            $message = __('messages.fields_required') . ' ' . implode(', ', $errors);
            return response()->json(
                $this->SetReturn(false, $message, null, null), 422
            );
        }

        // Kelompokkan item per Type (Y=Internal (NON PT), N=Eksternal (PT)). Default Y bila tak ada.
        $groups = ['Y' => [], 'N' => []];
        foreach ($payload['items'] as $item) {
            $t = ($item['type'] ?? 'Y');
            if (!in_array($t, ['Y', 'N'], true)) $t = 'Y';
            $groups[$t][] = $item;
        }

        DB::beginTransaction();
        try {
            // Validasi partial PER TIPE: total qty payload per (tipe,item quotation)
            // tidak boleh melebihi SISA = alokasi tipe itu - dipesan PO lain tipe sama.
            foreach ($groups as $type => $gitems) {
                if (empty($gitems)) continue;

                $qtyByLine = [];   // key "linkId-linkOrd" => qty total
                foreach ($gitems as $item) {
                    $linkId  = (int) $item['link_id'];
                    $linkOrd = (int) $item['link_ord'];
                    if (!$linkId) continue;
                    $key = $linkId . '-' . $linkOrd;
                    if (!isset($qtyByLine[$key])) {
                        $qtyByLine[$key] = ['product' => $item['product'], 'qty' => 0.0, 'linkId' => $linkId, 'linkOrd' => $linkOrd];
                    }
                    $qtyByLine[$key]['qty'] += (float) $item['qty'];
                }

                foreach ($qtyByLine as $line) {
                    $allocQty = (float) DB::table('quotationallocation')
                        ->where('QuotID', $line['linkId'])
                        ->where('QuotOrd', $line['linkOrd'])
                        ->where('Type', $type)
                        ->where('Status', 'Submitted')
                        ->value('Qty');

                    $orderedOther = (float) DB::table('purchaseorderitem as POX')
                        ->join('purchaseorder as POH', 'POX.IDM', '=', 'POH.ID')
                        ->where('POX.LinkID', $line['linkId'])
                        ->where('POX.LinkOrd', $line['linkOrd'])
                        ->where('POH.Type', $type)
                        ->when($idPO, fn ($qb) => $qb->where('POH.ID', '<>', $idPO))
                        ->where(fn ($qb) => $qb->whereNull('POH.Active')->orWhere('POH.Active', '<>', 'X'))
                        ->sum('POX.Qty');

                    $remaining = $allocQty - $orderedOther;
                    if ($line['qty'] > $remaining + 0.00001) {
                        DB::rollBack();
                        return response()->json($this->SetReturn(
                            false,
                            __('messages.item_qty_exceeds_remaining', [
                                'item'      => $line['product'],
                                'remaining' => rtrim(rtrim(number_format($remaining, 2, '.', ''), '0'), '.'),
                            ]),
                            null, null
                        ), 422);
                    }
                }
            }

            $header = [
                'TransDate'    => $payload['trans_date'],
                'DeliveryDate' => $payload['delivery_date'],
                'Currency'     => $payload['currency'],
                'ExchangeRate' => $payload['exchangerate'] ?: null,
                'Supplier'     => $payload['supplier'],
                'PaymentTerm'  => $payload['payment_terms'],
                'Remarks'      => $payload['remarks'],
                // Centang "Request Teknisi": supplier diminta mengirim data teknisi
                // setelah PO di-Submit (lihat TechnicianRequestController).
                'ReqTechnician'=> !empty($payload['req_technician']) ? 'Y' : null,
            ];

            $createdIds = [];

            if ($idPO) {
                // ── UPDATE: PO existing bertipe tunggal. Tulis ulang itemnya. ──
                $existing = DB::table('purchaseorder')->where('ID', $idPO)->first();
                if (!$existing) {
                    DB::rollBack();
                    return response()->json($this->SetReturn(false, __('messages.po_not_found'), null, null), 404);
                }
                // Hanya Draft yang boleh diubah (Sent terkunci).
                if ($existing->Status !== 'Draft') {
                    DB::rollBack();
                    return response()->json($this->SetReturn(false, __('messages.po_sent_cannot_modify'), null, null), 422);
                }
                DB::table('purchaseorder')->where('ID', $idPO)->update($header);
                DB::table('purchaseorderitem')->where('IDM', $idPO)->delete();

                // PO existing bertipe tunggal: hanya item bertipe sama yang ditulis
                // (pengaman bila ada baris tipe lain ikut terkirim).
                $poType = $existing->Type ?: 'Y';
                $sameType = array_values(array_filter($payload['items'],
                    fn ($it) => ($it['type'] ?? 'Y') === $poType));
                $this->insertPoItems($idPO, $sameType);
                StatusTracker::onSave('PO', $idPO);
                $createdIds[] = $idPO;
                $msg = __('messages.po_updated');
            } else {
                // ── CREATE: fan-out 1–2 PO per tipe yang qty-nya ada. ──
                foreach (['Y', 'N'] as $type) {
                    if (empty($groups[$type])) continue;

                    [$SW, $SWOrdinal] = $this->genPoNumber($type, $payload['trans_date']);
                    $newId = DB::table('purchaseorder')->insertGetId(array_merge($header, [
                        'UserName'  => session('UserEntry'),
                        'SW'        => $SW,
                        'SWOrdinal' => $SWOrdinal,
                        'Type'      => $type,
                        'Active'    => 'A',
                        'Status'    => 'Draft',
                    ]));

                    $this->insertPoItems($newId, $groups[$type]);
                    StatusTracker::onSave('PO', $newId);
                    $createdIds[] = $newId;
                }

                if (empty($createdIds)) {
                    DB::rollBack();
                    return response()->json($this->SetReturn(false, __('messages.at_least_one_item'), null, null), 422);
                }
                $msg = __('messages.po_draft_saved');
            }

            DB::commit();
            return response()->json($this->SetReturn(true, $msg, [
                'idPO'  => $createdIds[0],
                'idPOs' => $createdIds,
            ], null));

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(
                $this->SetReturn(false, $e->getMessage(), null, $e->getMessage()), 500
            );
        }
    }

    // Insert baris item PO (dipakai create fan-out & update).
    private function insertPoItems($idPO, array $items){
        foreach (array_values($items) as $i => $item) {
            $idUnit     = DB::table('unit')->where('SW', $item['uom'])->value('ID');
            $idCurrency = DB::table('unit')->where('SW', $item['currency'])->value('ID');
            $qty        = (float) $item['qty'];
            $price      = (float) $item['price'];

            DB::table('purchaseorderitem')->insert([
                'IDM'            => $idPO,
                'Ordinal'        => $i + 1,
                'Product'        => $item['product'],
                'ProductChinese' => $item['product_chinese'],
                'Qty'            => $qty,
                'Unit'           => $idUnit,
                'Price'          => $price,
                'Currency'       => $idCurrency,
                'Total'          => $qty * $price,
                'Supplier'       => $item['supplier'],
                'Note'           => $item['note'] ?? null,
                'LinkID'         => $item['link_id'],
                'LinkOrd'        => $item['link_ord'],
            ]);
        }
    }

    // Generate kode PO (SW) + SWOrdinal per Type, per bulan (berbasis TransDate).
    //   Y (Eksternal) -> POBP, N (NON PT) (Internal) -> POIP.
    private function genPoNumber($type, $transDate){
        $prefix = $type === 'Y' ? 'POIP' : 'POBP';
        $gen = DB::selectOne("
            SELECT CASE WHEN MAX(SWOrdinal) IS NULL THEN 1 ELSE MAX(SWOrdinal) + 1 END AS SWOrdinal
            FROM purchaseorder
            WHERE Type = ?
              AND MONTH(TransDate) = MONTH(?)
              AND YEAR(TransDate)  = YEAR(?)
        ", [$type, $transDate, $transDate]);
        $SWOrdinal = $gen->SWOrdinal;
        $SW = $prefix . '-' . date('Y', strtotime($transDate))
            . '/' . str_pad(date('m', strtotime($transDate)), 2, '0', STR_PAD_LEFT)
            . '/' . str_pad($SWOrdinal, 3, '0', STR_PAD_LEFT);
        return [$SW, $SWOrdinal];
    }

    // ── Submit: ubah status + kirim email ──────────────────────
    public function submit(Request $request){
        $payload  = $request->json()->all();
        $idPO     = $payload['id_po'];
        $emailRaw = $payload['emails'] ?? '';

        DB::beginTransaction();
        try {
            $po = DB::table('purchaseorder')->where('ID', $idPO)->first();
            if (!$po) {
                return response()->json(
                    $this->SetReturn(false, __('messages.po_not_found'), null, null), 404
                );
            }
            if ($po->Status === 'Sent') {
                return response()->json(
                    $this->SetReturn(false, __('messages.po_already_sent'), null, null), 422
                );
            }
            // Alokasi Internal/Eksternal sudah ditentukan akunting di level Quotation,
            // jadi PO Draft bisa langsung dikirim ke supplier (tanpa approval PO).
            if ($po->Status !== 'Draft') {
                return response()->json(
                    $this->SetReturn(false, __('messages.po_cannot_send'), null, null), 422
                );
            }

            DB::table('purchaseorder')->where('ID', $idPO)
                ->update(['Status' => 'Sent', 'Active' => 'P']);

            StatusTracker::onSubmit('PO', $idPO);

            // PO yang mencentang "Request Teknisi": beri notifikasi terpisah ke supplier
            // agar mengisi dokumen Request Teknisi (nama teknisi, pengalaman, bahasa, dll).
            if (($po->ReqTechnician ?? '') === 'Y') {
                \App\Helpers\Notifier::onTechnicianRequested($idPO);
            }

            DB::commit();

            // ── Kirim email + catat log + assignment (logika SAMA dengan assignmentAdd) ──
            $username = session('UserEntry');
            $now      = date('Y-m-d H:i:s');

            $msg = __('messages.po_processed');
            if (!empty(trim($emailRaw))) {
                $emailList = array_values(array_filter(
                    array_map('trim', explode(',', $emailRaw)),
                    fn ($e) => filter_var($e, FILTER_VALIDATE_EMAIL)
                ));

                if (!empty($emailList)) {
                    $hdr = $this->getPoHeader($idPO);
                    [$sentOk, $failed] = $this->sendPoEmailsAndLog($hdr, $emailList, $username, $now);
                    if (!empty($sentOk)) $msg .= ' ' . __('messages.email_sent_to') . ': ' . implode(', ', $sentOk) . '.';
                    if (!empty($failed)) $msg .= ' ' . __('messages.failed_send_email_msg') . implode(', ', $failed) . '.';

                    foreach ($emailList as $email) {
                        FacadesDB::table('document_assignments')->updateOrInsert(
                            ['Module' => 'PO', 'DocID' => $idPO, 'AssignedEmail' => $email],
                            [
                                'DocCode'     => $hdr->Code ?? null,
                                'AssignedBy'  => $username,
                                'Description' => null,
                                'Status'      => 'Open',
                                'ClosedAt'    => null,
                                'created_at'  => $now,
                            ]
                        );
                    }
                } else {
                    $msg .= __('messages.skip_email_msg');
                }
            }

            return response()->json($this->SetReturn(true, $msg, null, null));

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(
                $this->SetReturn(false, $e->getMessage(), null, $e->getMessage()), 500
            );
        }
    }

    // ── Print ──────────────────────────────────────────────────
    public function print(Request $request){
        $id_po = $request->id_po;

        $Header = FacadesDB::selectOne("
            SELECT
                PO.ID idPO, PO.TransDate, PO.DeliveryDate, PO.SW code_po,
                UC.SW Currency, PO.ExchangeRate,
                PO.Supplier, PT.DescriptionEN PaymentTerm, PO.Remarks, PO.Status, PO.UserName,
                IFNULL(PO.Type, '') Type
            FROM purchaseorder PO
            LEFT JOIN paymenttermm PT ON PO.PaymentTerm = PT.ID
            LEFT JOIN unit UC ON PO.Currency = UC.ID
            WHERE PO.ID = ?
        ", [$id_po]);

        if (!$Header) {
            abort(404);
        }

        $items = FacadesDB::select("
            SELECT
                POI.Ordinal,
                POI.Product,
                POI.ProductChinese,
                POI.Qty,
                POI.Price,
                POI.Total,
                POI.Supplier,
                POI.Note,
                UC.SW CurrencySW,
                UU.SW UnitSW,
                PII.Photo PhotoPI,
                SOD.Photo PhotoSupplier
            FROM purchaseorderitem POI
                JOIN unit UC ON POI.Currency = UC.ID
                JOIN unit UU ON POI.Unit = UU.ID
                LEFT JOIN quotationitem QI            ON POI.LinkID = QI.IDM AND POI.LinkOrd = QI.Ordinal
                LEFT JOIN requestquotationitem RFQI   ON QI.LinkID  = RFQI.IDM AND QI.LinkOrd = RFQI.Ordinal
                LEFT JOIN supplierofferitemdetail SOD ON RFQI.LinkID = SOD.LinkID AND RFQI.LinkOrd = SOD.LinkOrd AND RFQI.LinkDetail = SOD.Ordinal
                LEFT JOIN supplierofferitem SOI       ON SOD.LinkID = SOI.IDM AND SOD.LinkOrd = SOI.Ordinal
                LEFT JOIN purchaseinquiryitem PII     ON SOI.LinkID = PII.IDM AND SOI.LinkOrd = PII.Ordinal
            WHERE POI.IDM = ?
            ORDER BY POI.Ordinal
        ", [$id_po]);

        // PO Internal dicetak tanpa kop surat perusahaan (langsung ke judul).
        $isInternal = \App\Helpers\DocType::isInternal($Header->Type ?? null);

        return view('Buying.PurchaseOrder.print', compact('Header', 'items', 'isInternal'));
    }

    // ══════════════════════════════════════════════════════════
    //  ASSIGN TO / EMAIL ACTIVITY  (konsep sama dengan Request Quotation)
    // ══════════════════════════════════════════════════════════

    public function activity(Request $request){
        $key = $request->id_po ?? $request->id;
        if (!$key) {
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }
        $docId = $this->resolveDocId($key);
        if (!$docId) {
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }

        $emails = FacadesDB::select("SELECT Recipient, Subject, Status, Error, SentBy, created_at FROM email_logs WHERE Module='PO' AND DocID=? ORDER BY ID DESC", [$docId]);
        $assignments = FacadesDB::select("SELECT ID, AssignedEmail, AssignedBy, Description, Status, created_at, ClosedAt FROM document_assignments WHERE Module='PO' AND DocID=? ORDER BY ID DESC", [$docId]);

        return response()->json($this->SetReturn(true, 'OK', ['emails' => $emails, 'assignments' => $assignments], null), 200);
    }

    // Tambah assignee (email) + selalu kirim email. Anti-dobel: email yang sudah Open dilewati.
    public function assignmentAdd(Request $request){
        $key      = $request->id_po ?? $request->id;
        $emailRaw = $request->emails ?? $request->email_tujuan ?? '';

        if (!$key) {
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }

        $getHeader = $this->getPoHeader($key);
        if (!$getHeader) {
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }

        // Hanya boleh assign/kirim email kalau dokumen SUDAH disubmit (Active 'P'). Draft belum boleh.
        if (($getHeader->Status ?? '') !== 'Sent' && ($getHeader->Active ?? '') !== 'P') {
            return response()->json($this->SetReturn(false, __('messages.document_not_submitted'), null, null), 422);
        }

        $emailList = array_values(array_unique(array_filter(
            array_map('trim', explode(',', $emailRaw)),
            fn($e) => filter_var($e, FILTER_VALIDATE_EMAIL)
        )));
        if (empty($emailList)) {
            return response()->json($this->SetReturn(false, __('messages.email_cannot_be_null'), null, null), 422);
        }

        // Buang email yang SUDAH di-assign (Open) supaya tidak dobel & tidak kirim ulang.
        $existingOpen = FacadesDB::select("SELECT LOWER(AssignedEmail) AS e FROM document_assignments WHERE Module='PO' AND DocID=? AND Status='Open'", [$getHeader->ID]);
        $existingSet  = array_map(fn($r) => $r->e, $existingOpen);
        $skipped   = [];
        $newEmails = [];
        foreach ($emailList as $email) {
            if (in_array(strtolower($email), $existingSet, true)) {
                $skipped[] = $email;
            } else {
                $newEmails[] = $email;
            }
        }

        if (empty($newEmails)) {
            $assignments = FacadesDB::select("SELECT ID, AssignedEmail, AssignedBy, Description, Status, created_at, ClosedAt FROM document_assignments WHERE Module='PO' AND DocID=? ORDER BY ID DESC", [$getHeader->ID]);
            $emails = FacadesDB::select("SELECT Recipient, Subject, Status, Error, SentBy, created_at FROM email_logs WHERE Module='PO' AND DocID=? ORDER BY ID DESC", [$getHeader->ID]);
            return response()->json($this->SetReturn(false, __('messages.email_already_assigned') . ' (' . implode(', ', $skipped) . ')', [
                'assignments' => $assignments, 'emails' => $emails, 'skipped' => $skipped,
            ], null), 409);
        }

        $username = session('UserEntry');
        $now      = date('Y-m-d H:i:s');

        FacadesDB::beginTransaction();
        try {
            foreach ($newEmails as $email) {
                FacadesDB::table('document_assignments')->updateOrInsert(
                    ['Module' => 'PO', 'DocID' => $getHeader->ID, 'AssignedEmail' => $email],
                    [
                        'DocCode'     => $getHeader->Code ?? null,
                        'AssignedBy'  => $username,
                        'Description' => null,
                        'Status'      => 'Open',
                        'ClosedAt'    => null,
                        'created_at'  => $now,
                    ]
                );
            }

            [$sentOk, $failed, $errors] = $this->sendPoEmailsAndLog($getHeader, $newEmails, $username, $now);

            FacadesDB::commit();

            $assignments = FacadesDB::select("SELECT ID, AssignedEmail, AssignedBy, Description, Status, created_at, ClosedAt FROM document_assignments WHERE Module='PO' AND DocID=? ORDER BY ID DESC", [$getHeader->ID]);
            $emails = FacadesDB::select("SELECT Recipient, Subject, Status, Error, SentBy, created_at FROM email_logs WHERE Module='PO' AND DocID=? ORDER BY ID DESC", [$getHeader->ID]);

            $msg = __('messages.assigned_success');
            if (!empty($sentOk)) $msg .= ' ' . __('messages.email_sent_to') . ': ' . implode(', ', $sentOk) . '.';
            if (!empty($failed)) $msg .= ' ' . __('messages.failed_send_email_msg') . implode(', ', $failed) . '.';
            if (!empty($skipped)) $msg .= ' ' . __('messages.already_assigned_skipped') . ': ' . implode(', ', $skipped) . '.';

            return response()->json($this->SetReturn(true, $msg, [
                'assignments' => $assignments,
                'emails'      => $emails,
                'sent'        => $sentOk,
                'failed'      => $failed,
                'errors'      => $errors,
                'skipped'     => $skipped,
                'email_sent'  => !empty($sentOk),
            ], null), 200);
        } catch (\Exception $e) {
            FacadesDB::rollBack();
            return response()->json($this->SetReturn(false, $e->getMessage(), null, [["error" => $e->getMessage()]]), 500);
        }
    }

    // Resolusi ID/SW -> ID numerik purchaseorder
    private function resolveDocId($key){
        if (is_numeric($key)) {
            $h2 = FacadesDB::selectOne("SELECT ID FROM purchaseorder WHERE ID = ? LIMIT 1", [$key]);
            if ($h2) return $h2->ID;
        }
        $hdr = FacadesDB::selectOne("SELECT ID FROM purchaseorder WHERE SW = ? LIMIT 1", [$key]);
        if ($hdr) return $hdr->ID;
        return null;
    }

    // Header PO (untuk email) berdasarkan ID atau SW
    private function getPoHeader($key){
        $h = FacadesDB::select("
            SELECT PO.ID, PO.SW, PO.TransDate, PO.DeliveryDate, PO.Supplier,
                   PT.DescriptionEN PaymentTerm, PO.Remarks, PO.Status, PO.Active,
                   PO.UserName, PO.EntryDate, PO.SW AS Code
            FROM purchaseorder PO
            LEFT JOIN paymenttermm PT ON PO.PaymentTerm = PT.ID
            WHERE PO.ID = ? OR PO.SW = ?
            LIMIT 1
        ", [is_numeric($key) ? (int)$key : 0, $key]);
        return $h ? $h[0] : null;
    }

    // Kirim email PO + catat ke email_logs (dipakai submit & assignmentAdd)
    private function sendPoEmailsAndLog($getHeader, array $emailList, $username, $now){
        [$mailData, $subject] = $this->buildPoMailData($getHeader);
        $sent = []; $failed = []; $errors = [];
        foreach ($emailList as $email) {
            $status = 'Sent'; $error = null;
            try {
                Mail::to($email)->send(new GeneralMail($mailData, $subject, 'Buying.PurchaseOrder.mail'));
                $sent[] = $email;
            } catch (\Exception $e) {
                $status = 'Failed'; $error = $e->getMessage();
                $failed[] = $email;
                $errors[] = $email . ': ' . $e->getMessage();
            }
            FacadesDB::table('email_logs')->insert([
                'Module'     => 'PO',
                'DocID'      => $getHeader->ID,
                'DocCode'    => $getHeader->Code ?? null,
                'Recipient'  => $email,
                'Subject'    => $subject,
                'Status'     => $status,
                'Error'      => $error,
                'SentBy'     => $username,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
        return [$sent, $failed, $errors];
    }

    // Bangun payload email PO (dipakai bersama submit & assignmentAdd)
    private function buildPoMailData($getHeader){
        $items = FacadesDB::select("
            SELECT
                POI.Ordinal, POI.Product, POI.ProductChinese, POI.Qty, POI.Price, POI.Total,
                POI.Supplier, POI.Note,
                UC.SW CurrencySW, UU.SW UnitSW,
                PII.Photo PhotoPI, SOD.Photo PhotoSupplier
            FROM purchaseorderitem POI
            JOIN unit UC ON POI.Currency = UC.ID
            JOIN unit UU ON POI.Unit     = UU.ID
            LEFT JOIN quotationitem QI            ON POI.LinkID = QI.IDM AND POI.LinkOrd = QI.Ordinal
            LEFT JOIN requestquotationitem RFQI   ON QI.LinkID  = RFQI.IDM AND QI.LinkOrd = RFQI.Ordinal
            LEFT JOIN supplierofferitemdetail SOD ON RFQI.LinkID = SOD.LinkID AND RFQI.LinkOrd = SOD.LinkOrd AND RFQI.LinkDetail = SOD.Ordinal
            LEFT JOIN supplierofferitem SOI       ON SOD.LinkID = SOI.IDM AND SOD.LinkOrd = SOI.Ordinal
            LEFT JOIN purchaseinquiryitem PII     ON SOI.LinkID = PII.IDM AND SOI.LinkOrd = PII.Ordinal
            WHERE POI.IDM = ?
            ORDER BY POI.Ordinal
        ", [$getHeader->ID]);

        $data = [
            'code_po'       => $getHeader->SW,
            'po_date'       => $getHeader->TransDate,
            'delivery_date' => $getHeader->DeliveryDate,
            'supplier'      => $getHeader->Supplier,
            'payment_terms' => $getHeader->PaymentTerm,
            'status'        => 'Sent',
            'entry_by'      => $getHeader->UserName,
            'entry_date'    => \Carbon\Carbon::parse($getHeader->EntryDate ?? now())->format('d M Y'),
            'remarks'       => $getHeader->Remarks ?? null,
            '_attach_files' => [],
            'items'         => collect($items)->map(fn ($i) => [
                'product'         => $i->Product,
                'product_chinese' => $i->ProductChinese,
                'qty'             => $i->Qty,
                'uom'             => $i->UnitSW,
                'currency'        => $i->CurrencySW,
                'price'           => $i->Price,
                'total_price'     => $i->Total,
                'supplier'        => $i->Supplier,
                'note'            => $i->Note,
                'photo_pi'        => $i->PhotoPI,
                'photo_supplier'  => $i->PhotoSupplier,
            ])->toArray(),
        ];

        $subject = 'PO - ' . $getHeader->SW . ' - '
            . \Carbon\Carbon::parse($getHeader->TransDate)->format('d M Y');
        return [$data, $subject];
    }
}