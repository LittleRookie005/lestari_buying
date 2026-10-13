<?php

namespace App\Http\Controllers\Buying;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB as FacadesDB;

/**
 * AccountingAllocationController — "Alokasi Akunting".
 *
 * Akunting memecah qty tiap item Quotation menjadi porsi Internal (Type=Y)
 * dan Eksternal (Type=N) SEBELUM PO dibuat. Hasil alokasi (Status=Submitted)
 * menjadi sumber Get Items di Purchase Order.
 *
 * Aturan: SUM(Qty semua tipe per item) = quotationitem.Qty (wajib habis saat Submit).
 * Tabel: quotationallocation (QuotID=quotationitem.IDM, QuotOrd=quotationitem.Ordinal).
 */
class AccountingAllocationController extends Controller
{
    private function SetReturn($success, $message, $data, $error){
        return compact('success', 'message', 'data', 'error');
    }

    // Hanya level akunting / superuser yang boleh mengalokasi.
    private function guard(){
        $level = strtolower(session('LevelUser') ?? '');
        return \App\Helpers\ModuleAccess::canApprove($level, 'ALLOC');
    }

    // ── Index: daftar Quotation yang sudah submit + status alokasinya ──
    public function index(){
        if (!$this->guard()) {
            return redirect('/');
        }

        $data = FacadesDB::select("
            SELECT
                Q.ID,
                Q.RefNo,
                DATE_FORMAT(Q.TransDate, '%d %M %Y')                             TransDate,
                Q.Remarks,
                CONCAT('QUO ', LPAD(DAY(Q.TransDate),2,'0'), '/', LPAD(Q.SWMonth,2,'0'),
                       '/', Q.SWYear, '/', LPAD(Q.SWOrdinal,3,'0'))              Code,
                (SELECT COUNT(*) FROM quotationitem QI WHERE QI.IDM = Q.ID)      TotalItem,
                (SELECT COUNT(*) FROM quotationallocation A WHERE A.QuotID = Q.ID)                          AllocRows,
                (SELECT COUNT(*) FROM quotationallocation A WHERE A.QuotID = Q.ID AND A.Status='Submitted') AllocSubmitted
            FROM quotation Q
            WHERE Q.Active = 'P'
            ORDER BY Q.ID DESC
        ");

        // Status alokasi per quotation: Belum / Draft / Submitted.
        foreach ($data as $row) {
            if ((int) $row->AllocRows === 0) {
                $row->AllocStatus = 'Belum';
            } elseif ((int) $row->AllocSubmitted > 0 && (int) $row->AllocSubmitted === (int) $row->AllocRows) {
                $row->AllocStatus = 'Submitted';
            } else {
                $row->AllocStatus = 'Draft';
            }
        }

        return view('Buying.AccountingAllocation.index', compact('data'));
    }

    // ── Show: form alokasi untuk 1 quotation ──────────────────────────
    public function show(Request $request){
        if (!$this->guard()) {
            return response()->json($this->SetReturn(false, __('messages.no_permission'), null, null), 403);
        }

        $idQuo = $request->id_quotation;

        $Header = FacadesDB::selectOne("
            SELECT
                Q.ID        idQuotation,
                Q.RefNo,
                DATE_FORMAT(Q.TransDate, '%Y-%m-%d')    TransDate,
                IFNULL(Q.Remarks, '')                   Remarks,
                CONCAT('QUO ', LPAD(DAY(Q.TransDate),2,'0'), '/', LPAD(Q.SWMonth,2,'0'),
                       '/', Q.SWYear, '/', LPAD(Q.SWOrdinal,3,'0'))  Code
            FROM quotation Q
            WHERE Q.ID = ?
        ", [$idQuo]);

        if (!$Header) {
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }

        // Tahapan: create (belum ada alokasi) -> draft (tersimpan, boleh Submit & edit)
        // -> view (sudah Submitted, terkunci).
        $submitted = (int) FacadesDB::selectOne(
            "SELECT COUNT(*) c FROM quotationallocation WHERE QuotID = ? AND Status = 'Submitted'", [$idQuo]
        )->c;
        $rowCount = (int) FacadesDB::selectOne(
            "SELECT COUNT(*) c FROM quotationallocation WHERE QuotID = ?", [$idQuo]
        )->c;
        $mode = $submitted > 0 ? 'view' : ($rowCount > 0 ? 'draft' : 'create');

        $items = FacadesDB::select("
            SELECT
                QI.Ordinal,
                QI.Product,
                QI.ProductChinese,
                QI.Qty,
                UU.SW  UnitSW,
                IFNULL((SELECT A.Qty FROM quotationallocation A
                        WHERE A.QuotID = QI.IDM AND A.QuotOrd = QI.Ordinal AND A.Type = 'Y'), 0) QtyInternal,
                IFNULL((SELECT A.Qty FROM quotationallocation A
                        WHERE A.QuotID = QI.IDM AND A.QuotOrd = QI.Ordinal AND A.Type = 'N'), 0) QtyExternal,
                QI.Price
            FROM quotationitem QI
            JOIN unit UU ON QI.Unit = UU.ID
            WHERE QI.IDM = ?
            ORDER BY QI.Ordinal
        ", [$idQuo]);

        $returnHTML = view('Buying.AccountingAllocation.show', compact('Header', 'items', 'mode'))->render();

        return response()->json($this->SetReturn(true, __('messages.success'), ['html' => $returnHTML], null));
    }

    // ── Print: cetak hasil alokasi 1 quotation (gaya sama dgn modul lain) ──
    public function print(Request $request){
        if (!$this->guard()) {
            return redirect('/');
        }

        $idQuo = $request->id_quotation;

        $Header = FacadesDB::selectOne("
            SELECT
                Q.ID        idQuotation,
                Q.RefNo,
                Q.TransDate,
                IFNULL(Q.Remarks, '')                   Remarks,
                CONCAT('QUO ', LPAD(DAY(Q.TransDate),2,'0'), '/', LPAD(Q.SWMonth,2,'0'),
                       '/', Q.SWYear, '/', LPAD(Q.SWOrdinal,3,'0'))  Code,
                (SELECT COUNT(*) FROM quotationallocation A WHERE A.QuotID = Q.ID)                          AllocRows,
                (SELECT COUNT(*) FROM quotationallocation A WHERE A.QuotID = Q.ID AND A.Status='Submitted') AllocSubmitted
            FROM quotation Q
            WHERE Q.ID = ?
        ", [$idQuo]);

        if (!$Header) abort(404);

        $Header->AllocStatus = (int) $Header->AllocRows === 0
            ? 'Belum'
            : ((int) $Header->AllocSubmitted > 0 ? 'Submitted' : 'Draft');

        $items = FacadesDB::select("
            SELECT
                QI.Ordinal,
                QI.Product,
                QI.ProductChinese,
                QI.Qty,
                QI.Price,
                UU.SW  UnitSW,
                IFNULL((SELECT A.Qty FROM quotationallocation A
                        WHERE A.QuotID = QI.IDM AND A.QuotOrd = QI.Ordinal AND A.Type = 'Y'), 0) QtyInternal,
                IFNULL((SELECT A.Qty FROM quotationallocation A
                        WHERE A.QuotID = QI.IDM AND A.QuotOrd = QI.Ordinal AND A.Type = 'N'), 0) QtyExternal
            FROM quotationitem QI
            JOIN unit UU ON QI.Unit = UU.ID
            WHERE QI.IDM = ?
            ORDER BY QI.Ordinal
        ", [$idQuo]);

        return view('Buying.AccountingAllocation.print', compact('Header', 'items'));
    }

    // ── Save draft: boleh sebagian (belum wajib habis) ────────────────
    public function store(Request $request){
        return $this->persist($request, false);
    }

    // ── Submit: wajib habis (SUM per item = qty) lalu kunci ───────────
    public function submit(Request $request){
        return $this->persist($request, true);
    }

    /**
     * Simpan alokasi. $finalize=false -> Draft (boleh kurang),
     * $finalize=true -> Submitted (wajib SUM = qty, tidak boleh lebih).
     */
    private function persist(Request $request, bool $finalize){
        if (!$this->guard()) {
            return response()->json($this->SetReturn(false, __('messages.no_permission'), null, null), 403);
        }

        $payload = $request->json()->all();
        $idQuo   = (int) ($payload['id_quotation'] ?? 0);
        $items   = $payload['items'] ?? [];

        if (!$idQuo) {
            return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
        }

        DB::beginTransaction();
        try {
            $quo = DB::table('quotation')->where('ID', $idQuo)->first();
            if (!$quo) {
                DB::rollBack();
                return response()->json($this->SetReturn(false, __('messages.data_not_found'), null, null), 404);
            }

            // Tidak boleh mengubah alokasi yang sudah Submitted.
            $alreadySubmitted = DB::table('quotationallocation')
                ->where('QuotID', $idQuo)->where('Status', 'Submitted')->exists();
            if ($alreadySubmitted) {
                DB::rollBack();
                return response()->json($this->SetReturn(false, __('messages.allocation_already_submitted'), null, null), 422);
            }

            // Qty asli tiap item quotation (untuk validasi).
            $quotQty = DB::table('quotationitem')->where('IDM', $idQuo)
                ->pluck('Qty', 'Ordinal');   // [Ordinal => Qty]

            $status = $finalize ? 'Submitted' : 'Draft';
            $rows   = [];

            foreach ($items as $it) {
                $ord = (int) ($it['ordinal'] ?? 0);
                $qy  = (int) ($it['qty_internal'] ?? 0);
                $qn  = (int) ($it['qty_external'] ?? 0);

                if (!isset($quotQty[$ord])) {
                    continue; // ordinal tak dikenal, abaikan
                }
                $max = (int) $quotQty[$ord];

                if ($qy < 0 || $qn < 0) {
                    DB::rollBack();
                    return response()->json($this->SetReturn(false, __('messages.allocation_negative'), null, null), 422);
                }

                $sum = $qy + $qn;
                // Tidak boleh melebihi qty quotation (berlaku Draft & Submit).
                if ($sum > $max) {
                    DB::rollBack();
                    return response()->json($this->SetReturn(false,
                        __('messages.allocation_exceeds', ['item' => $ord, 'max' => $max]), null, null), 422);
                }
                // Submit: wajib habis.
                if ($finalize && $sum !== $max) {
                    DB::rollBack();
                    return response()->json($this->SetReturn(false,
                        __('messages.allocation_not_full', ['item' => $ord, 'max' => $max]), null, null), 422);
                }

                if ($qy > 0) $rows[] = ['QuotID' => $idQuo, 'QuotOrd' => $ord, 'Type' => 'Y', 'Qty' => $qy, 'Status' => $status];
                if ($qn > 0) $rows[] = ['QuotID' => $idQuo, 'QuotOrd' => $ord, 'Type' => 'N', 'Qty' => $qn, 'Status' => $status];
            }

            if ($finalize && empty($rows)) {
                DB::rollBack();
                return response()->json($this->SetReturn(false, __('messages.allocation_empty'), null, null), 422);
            }

            // Ganti total: buang alokasi Draft lama untuk quotation ini, tulis ulang.
            DB::table('quotationallocation')->where('QuotID', $idQuo)->delete();
            if (!empty($rows)) {
                DB::table('quotationallocation')->insert($rows);
            }

            DB::commit();

            $msg = $finalize ? __('messages.allocation_submitted') : __('messages.allocation_saved');
            return response()->json($this->SetReturn(true, $msg, ['idQuotation' => $idQuo], null));

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($this->SetReturn(false, $e->getMessage(), null, $e->getMessage()), 500);
        }
    }
}
