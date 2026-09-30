<?php

namespace App\Http\Controllers\Buying;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB as FacadesDB;

use App\Helpers\Notifier;

/**
 * TechnicianRequestController — "Request Teknisi".
 *
 * Buyer mencentang "Request Teknisi" saat membuat PO (purchaseorder.ReqTechnician='Y').
 * Setelah PO di-Submit, supplier menerima notifikasi + tampil di dashboard, lalu
 * SUPPLIER membuat dokumen Request Teknisi dari PO tersebut.
 *
 * Satu baris item = satu TEKNISI:
 *   nama teknisi, jenis teknisi, mesin (dari item PO), pengalaman (tahun),
 *   bahasa (EN / ZH / keduanya), estimasi tanggal datang, estimasi lama tinggal (hari).
 *
 * Tabel: technicianrequest (header) + technicianrequestitem (item).
 */
class TechnicianRequestController extends Controller{
    
    private function SetReturn($success, $message, $data, $error){
        return compact('success', 'message', 'data', 'error');
    }

    /** Level yang boleh membuat/mengubah dokumen (pemilik modul). */
    private function isOwner(){
        $level = strtolower(session('LevelUser') ?? '');
        return !\App\Helpers\ModuleAccess::isViewOnly($level, 'TRQ');
    }

    /** Supplier hanya melihat dokumen miliknya sendiri. */
    private function supplierFilter($alias = 'T'){
        $level = strtolower(session('LevelUser') ?? '');
        $sup   = auth()->user()->Supplier ?? null;
        if ($level === 'supplier' && $sup) {
            return " AND {$alias}.Supplier = " . FacadesDB::getPdo()->quote($sup) . " ";
        }
        return '';
    }

    // ── Index: daftar Request Teknisi + PO yang menunggu dibuatkan ─────
    public function index(){
        $level    = strtolower(session('LevelUser') ?? '');
        $viewOnly = \App\Helpers\ModuleAccess::isViewOnly($level, 'TRQ');

        // View-only (buyer) tetap boleh membuka list untuk memantau.
        $supT = $this->supplierFilter('T');

        $data = FacadesDB::select("
            SELECT
                T.ID,
                T.SW                                            Code,
                T.CodePO,
                T.LinkPO,
                DATE_FORMAT(T.TransDate, '%d %M %Y')            TransDate,
                IFNULL(T.Supplier, '-')                         Supplier,
                IFNULL(T.Remarks, '')                           Remarks,
                T.Status,
                (SELECT COUNT(*) FROM technicianrequestitem I WHERE I.IDM = T.ID) TotalTech
            FROM technicianrequest T
            WHERE T.Active <> 'C' {$supT}
            ORDER BY T.ID DESC
        ");

        // PO yang minta teknisi & SUDAH dikirim, tapi belum dibuatkan dokumennya.
        $supPO = $this->supplierFilter('PO');
        $pendingPO = FacadesDB::select("
            SELECT
                PO.ID,
                PO.SW                                           CodePO,
                IFNULL(PO.Supplier, '-')                        Supplier,
                DATE_FORMAT(PO.TransDate, '%d %M %Y')           TransDate,
                DATE_FORMAT(PO.DeliveryDate, '%d %M %Y')        DeliveryDate,
                (SELECT COUNT(*) FROM purchaseorderitem X WHERE X.IDM = PO.ID) TotalItem
            FROM purchaseorder PO
            WHERE PO.ReqTechnician = 'Y'
              AND PO.Status <> 'Draft'
              AND PO.Active <> 'C'
              AND NOT EXISTS (SELECT 1 FROM technicianrequest T
                              WHERE T.LinkPO = PO.ID AND T.Active <> 'C')
              {$supPO}
            ORDER BY PO.ID DESC
        ");

        return view('Buying.TechnicianRequest.index', compact('data', 'pendingPO', 'viewOnly'));
    }

    // ── Create: form kosong dari sebuah PO ────────────────────────────
    public function create(Request $request){
        if (!$this->isOwner()) {
            return response()->json($this->SetReturn(false, __('messages.no_permission'), null, null), 403);
        }

        $idPO = (int) $request->id_po;
        $po   = $this->getPo($idPO);

        if (!$po) {
            return response()->json($this->SetReturn(false, __('messages.po_not_found'), null, null), 404);
        }
        if (($po->ReqTechnician ?? '') !== 'Y') {
            return response()->json($this->SetReturn(false, __('messages.trq_po_not_requested'), null, null), 422);
        }
        if ($po->Status === 'Draft') {
            return response()->json($this->SetReturn(false, __('messages.trq_po_not_sent'), null, null), 422);
        }

        $exist = FacadesDB::selectOne(
            "SELECT ID FROM technicianrequest WHERE LinkPO = ? AND Active <> 'C' LIMIT 1", [$idPO]
        );
        if ($exist) {
            // Sudah pernah dibuat -> langsung buka dokumennya.
            return $this->show(new Request(['id_trq' => $exist->ID]));
        }

        $Header = (object) [
            'idTRQ'     => null,
            'SW'        => null,
            'LinkPO'    => $po->ID,
            'CodePO'    => $po->SW,
            'TransDate' => date('Y-m-d'),
            'Supplier'  => $po->Supplier,
            'Remarks'   => '',
            'Status'    => null,
            'UserName'  => session('UserEntry'),
        ];

        return $this->renderForm($Header, [], $this->poMachines($idPO), 'create');
    }

    // ── Show: buka dokumen yang sudah ada ─────────────────────────────
    public function show(Request $request){
        $idTRQ = (int) $request->id_trq;

        $Header = FacadesDB::selectOne("
            SELECT
                T.ID                                    idTRQ,
                T.SW,
                T.LinkPO,
                T.CodePO,
                DATE_FORMAT(T.TransDate, '%Y-%m-%d')    TransDate,
                IFNULL(T.Supplier, '')                  Supplier,
                IFNULL(T.Remarks, '')                   Remarks,
                T.Status,
                T.UserName
            FROM technicianrequest T
            WHERE T.ID = ?
        ", [$idTRQ]);

        if (!$Header) {
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }

        $items = FacadesDB::select("
            SELECT
                I.Ordinal,
                I.TechnicianName,
                I.TechnicianType,
                I.Machine,
                I.MachineChinese,
                I.LinkID,
                I.LinkOrd,
                I.Experience,
                I.Language,
                DATE_FORMAT(I.EstArrival, '%Y-%m-%d')   EstArrival,
                I.EstDuration,
                I.Note
            FROM technicianrequestitem I
            WHERE I.IDM = ?
            ORDER BY I.Ordinal
        ", [$idTRQ]);

        // Draft masih boleh diedit pemiliknya; Submitted terkunci.
        $mode = ($Header->Status === 'Submitted' || !$this->isOwner()) ? 'view' : 'draft';

        return $this->renderForm($Header, $items, $this->poMachines($Header->LinkPO), $mode);
    }

    /** Render form (dipakai create & show). */
    private function renderForm($Header, $items, $machines, $mode){
        $countItems = count($items);
        $viewOnly   = !$this->isOwner();

        $returnHTML = view('Buying.TechnicianRequest.show', compact(
            'Header', 'items', 'machines', 'countItems', 'mode', 'viewOnly'
        ))->render();

        return response()->json(
            $this->SetReturn(true, __('messages.success'), ['html' => $returnHTML], null)
        );
    }

    /** Daftar mesin (item PO) untuk dropdown "untuk mesin apa". */
    private function poMachines($idPO){
        return FacadesDB::select("
            SELECT
                POI.Ordinal,
                POI.Product,
                POI.ProductChinese,
                POI.Qty,
                UU.SW   UnitSW
            FROM purchaseorderitem POI
            JOIN unit UU ON POI.Unit = UU.ID
            WHERE POI.IDM = ?
            ORDER BY POI.Ordinal
        ", [$idPO]);
    }

    /** Header PO (untuk create & validasi). */
    private function getPo($idPO){
        return FacadesDB::selectOne("
            SELECT ID, SW, Supplier, Status, Active, IFNULL(ReqTechnician,'') ReqTechnician,
                   TransDate, DeliveryDate
            FROM purchaseorder WHERE ID = ?
        ", [$idPO]);
    }

    // ── Save draft ────────────────────────────────────────────────────
    public function store(Request $request){
        return $this->persist($request, false);
    }

    // ── Submit: kunci dokumen + beri tahu buyer ───────────────────────
    public function submit(Request $request){
        return $this->persist($request, true);
    }

    /**
     * Simpan dokumen. $finalize=false -> Draft, true -> Submitted (terkunci).
     * Item wajib lengkap saat Submit (nama, jenis, mesin, pengalaman, bahasa,
     * estimasi datang, estimasi lama tinggal).
     */
    private function persist(Request $request, bool $finalize){
        if (!$this->isOwner()) {
            return response()->json($this->SetReturn(false, __('messages.no_permission'), null, null), 403);
        }

        $payload = $request->json()->all();
        $idTRQ   = $payload['id_trq'] ?? null;
        $idPO    = (int) ($payload['link_po'] ?? 0);
        $items   = $payload['items'] ?? [];

        if (empty($items)) {
            return response()->json($this->SetReturn(false, __('messages.trq_at_least_one_tech'), null, null), 422);
        }

        $po = $this->getPo($idPO);
        if (!$po) {
            return response()->json($this->SetReturn(false, __('messages.po_not_found'), null, null), 404);
        }

        // Validasi tiap baris teknisi.
        $rows = [];
        foreach (array_values($items) as $i => $it) {
            $name = trim($it['technician_name'] ?? '');
            $type = trim($it['technician_type'] ?? '');
            $ord  = (int) ($it['machine_ord'] ?? 0);
            $exp  = $it['experience'] ?? null;
            $lang = strtoupper(trim($it['language'] ?? 'EN'));
            $eta  = $it['est_arrival'] ?? null;
            $dur  = $it['est_duration'] ?? null;

            if (!in_array($lang, ['EN', 'ZH', 'BOTH'], true)) $lang = 'EN';

            if ($finalize) {
                $missing = [];
                if ($name === '')                     $missing[] = __('labels.technician_name');
                if ($type === '')                     $missing[] = __('labels.technician_type');
                if (!$ord)                            $missing[] = __('labels.machine');
                if ($exp === null || $exp === '')     $missing[] = __('labels.experience_years');
                if (empty($eta))                      $missing[] = __('labels.est_arrival');
                if ($dur === null || $dur === '')     $missing[] = __('labels.est_duration');

                if (!empty($missing)) {
                    return response()->json($this->SetReturn(false,
                        __('messages.trq_row_incomplete', ['row' => $i + 1]) . ' ' . implode(', ', $missing),
                        null, null), 422);
                }
                if ((int) $exp < 0 || (int) $dur < 1) {
                    return response()->json($this->SetReturn(false,
                        __('messages.trq_row_invalid_number', ['row' => $i + 1]), null, null), 422);
                }
            }

            // Snapshot nama mesin dari item PO (sumber kebenaran = purchaseorderitem).
            $machine = $ord
                ? FacadesDB::selectOne("SELECT Product, ProductChinese FROM purchaseorderitem WHERE IDM = ? AND Ordinal = ?", [$idPO, $ord])
                : null;

            $rows[] = [
                'Ordinal'        => $i + 1,
                'TechnicianName' => $name ?: null,
                'TechnicianType' => $type ?: null,
                'Machine'        => $machine->Product        ?? null,
                'MachineChinese' => $machine->ProductChinese ?? null,
                'LinkID'         => $ord ? $idPO : null,
                'LinkOrd'        => $ord ?: null,
                'Experience'     => ($exp === null || $exp === '') ? null : (int) $exp,
                'Language'       => $lang,
                'EstArrival'     => $eta ?: null,
                'EstDuration'    => ($dur === null || $dur === '') ? null : (int) $dur,
                'Note'           => $it['note'] ?? null,
            ];
        }

        DB::beginTransaction();
        try {
            $header = [
                'LinkPO'    => $idPO,
                'CodePO'    => $po->SW,
                'TransDate' => ($payload['trans_date'] ?? '') ?: date('Y-m-d'),
                'Supplier'  => $po->Supplier,
                'Remarks'   => $payload['remarks'] ?? null,
            ];

            if ($idTRQ) {
                $existing = DB::table('technicianrequest')->where('ID', $idTRQ)->first();
                if (!$existing) {
                    DB::rollBack();
                    return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
                }
                if ($existing->Status === 'Submitted') {
                    DB::rollBack();
                    return response()->json($this->SetReturn(false, __('messages.trq_already_submitted'), null, null), 422);
                }
                DB::table('technicianrequest')->where('ID', $idTRQ)->update($header);
                DB::table('technicianrequestitem')->where('IDM', $idTRQ)->delete();
            } else {
                // Satu PO hanya boleh punya satu dokumen aktif.
                $dup = DB::table('technicianrequest')
                    ->where('LinkPO', $idPO)->where('Active', '<>', 'C')->first();
                if ($dup) {
                    DB::rollBack();
                    return response()->json($this->SetReturn(false, __('messages.trq_already_exists'), null, null), 422);
                }

                [$SW, $SWOrdinal] = $this->genTrqNumber($header['TransDate']);
                $idTRQ = DB::table('technicianrequest')->insertGetId(array_merge($header, [
                    'SW'        => $SW,
                    'SWOrdinal' => $SWOrdinal,
                    'Status'    => 'Draft',
                    'Active'    => 'A',
                    'UserName'  => session('UserEntry'),
                ]));
            }

            foreach ($rows as $r) {
                DB::table('technicianrequestitem')->insert(array_merge($r, ['IDM' => $idTRQ]));
            }

            if ($finalize) {
                DB::table('technicianrequest')->where('ID', $idTRQ)
                    ->update(['Status' => 'Submitted', 'Active' => 'P']);
            }

            DB::commit();

            // Beri tahu buyer bahwa data teknisi sudah dikirim supplier.
            if ($finalize) {
                Notifier::onSubmit('TRQ', $idTRQ);
            }

            $msg = $finalize ? __('messages.trq_submitted') : __('messages.trq_saved');
            return response()->json($this->SetReturn(true, $msg, ['idTRQ' => $idTRQ], null));

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($this->SetReturn(false, $e->getMessage(), null, $e->getMessage()), 500);
        }
    }

    /** Generate kode dokumen (TRQ-YYYY/MM/NNN) per bulan berbasis TransDate. */
    private function genTrqNumber($transDate){
        $gen = DB::selectOne("
            SELECT CASE WHEN MAX(SWOrdinal) IS NULL THEN 1 ELSE MAX(SWOrdinal) + 1 END AS SWOrdinal
            FROM technicianrequest
            WHERE MONTH(TransDate) = MONTH(?) AND YEAR(TransDate) = YEAR(?)
        ", [$transDate, $transDate]);

        $SWOrdinal = $gen->SWOrdinal;
        $SW = 'TRQ-' . date('Y', strtotime($transDate))
            . '/' . str_pad(date('m', strtotime($transDate)), 2, '0', STR_PAD_LEFT)
            . '/' . str_pad($SWOrdinal, 3, '0', STR_PAD_LEFT);

        return [$SW, $SWOrdinal];
    }

    // ── Print ─────────────────────────────────────────────────────────
    public function print(Request $request){
        $idTRQ = (int) $request->id_trq;

        $Header = FacadesDB::selectOne("
            SELECT T.ID, T.SW, T.CodePO, T.LinkPO, T.TransDate, T.Supplier, T.Remarks,
                   T.Status, T.UserName, T.EntryDate,
                   PO.TransDate PODate, PO.DeliveryDate, IFNULL(PO.Type, '') Type
            FROM technicianrequest T
            LEFT JOIN purchaseorder PO ON T.LinkPO = PO.ID
            WHERE T.ID = ?
        ", [$idTRQ]);

        if (!$Header) {
            abort(404);
        }

        // Ikut tipe PO induknya: Internal dicetak tanpa kop surat perusahaan.
        $isInternal = \App\Helpers\DocType::isInternal($Header->Type ?? null);

        $items = FacadesDB::select("
            SELECT Ordinal, TechnicianName, TechnicianType, Machine, MachineChinese,
                   Experience, Language, EstArrival, EstDuration, Note
            FROM technicianrequestitem
            WHERE IDM = ?
            ORDER BY Ordinal
        ", [$idTRQ]);

        return view('Buying.TechnicianRequest.print', compact('Header', 'items', 'isInternal'));
    }
}
