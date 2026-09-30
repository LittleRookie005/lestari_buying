{{--
    Bar aksi cetak (tampil di layar saja, hilang saat dicetak).
    Sertakan tepat setelah <body ...> di tiap halaman cetak, dan HAPUS auto-print.

    - Cetak      : dialog print browser (native) = persis print preview.
    - Export PDF : unduh file .pdf langsung (html2pdf) tanpa dialog — jalan di Safari.

    Target konten yang diekspor: elemen .page atau .paper pada halaman cetak.
    Pakai: @include('components._print_actions')
--}}
<div class="print-actions no-print">
    <span class="print-actions-hint">{{ __('labels.print_or_export') }}</span>
    <div class="print-actions-btns">
        <button type="button" onclick="window.print()">
            <i class="fa-solid fa-print"></i>&nbsp; {{ __('labels.print') }}
        </button>
        <button type="button" id="btnExportPdf" onclick="exportAsPdf(this)">
            <i class="fa-solid fa-file-pdf"></i>&nbsp; {{ __('labels.export_pdf') }}
        </button>
        <button type="button" class="pa-close" onclick="window.close()">
            <i class="fa-solid fa-xmark"></i>&nbsp; {{ __('labels.close') }}
        </button>
    </div>
</div>

<style>
    .print-actions {
        position: sticky; top: 0; left: 0; right: 0; z-index: 99999;
        display: flex; align-items: center; justify-content: space-between; gap: 12px;
        flex-wrap: wrap;
        padding: 10px 16px; background: #2c2738; color: #fff;
        box-shadow: 0 2px 10px rgba(0,0,0,.22);
        font-family: 'Segoe UI', Tahoma, sans-serif;
    }
    .print-actions-hint { font-size: 12px; opacity: .85; }
    .print-actions-btns { display: flex; gap: 8px; }
    .print-actions button {
        padding: 7px 18px; border: none; border-radius: 6px;
        font-size: 13px; font-weight: 600; cursor: pointer; font-family: inherit;
        transition: filter .15s;
    }
    .print-actions button:hover { filter: brightness(1.08); }
    .print-actions button:disabled { opacity: .6; cursor: progress; }
    .print-actions button:nth-child(1) { background: #7367f0; color: #fff; }
    .print-actions button#btnExportPdf { background: #28c76f; color: #fff; }
    .print-actions button.pa-close { background: #fff; color: #2c2738; }
    @media print { .print-actions, .no-print { display: none !important; } }
</style>

<script src="{{ asset('assets/vendor/libs/html2pdf/html2pdf.bundle.min.js') }}"></script>
<script>
    /* Nama file PDF aman (buang karakter ilegal). */
    function pdfFileName() {
        return ((document.title || 'document')
            .replace(/[\/\\:*?"<>|]+/g, '-').replace(/\s+/g, ' ').trim() || 'document') + '.pdf';
    }

    /* Export PDF: unduh langsung tanpa dialog print (kompatibel Safari). */
    function exportAsPdf(btn) {
        var el = document.querySelector('.page, .paper') || document.body;
        if (typeof html2pdf === 'undefined' || !el) { window.print(); return; }

        var old = null;
        if (btn) { old = btn.innerHTML; btn.disabled = true; btn.innerHTML = '⏳'; }

        // html2canvas memakai CSS layar (bukan @media print). Di layar .page punya min-height:297mm
        // agar tampak seperti satu lembar A4 penuh; saat capture, tinggi 297mm (+ pembulatan) tumpah
        // jadi HALAMAN KE-2 KOSONG. Nonaktifkan sementara min-height/height saat export, lalu kembalikan.
        var prevMinH = el.style.minHeight, prevH = el.style.height;
        el.style.minHeight = '0';
        el.style.height = 'auto';
        var restore = function () {
            el.style.minHeight = prevMinH;
            el.style.height = prevH;
            if (btn) { btn.disabled = false; btn.innerHTML = old; }
        };

        // Lebar penuh elemen (px). Tanpa ini, html2canvas menangkap selebar jendela popup;
        // kalau jendela lebih sempit dari halaman (mis. .page 210mm), sisi kanan KEPOTONG di PDF.
        var fullWidth = Math.max(el.scrollWidth, el.offsetWidth, document.documentElement.scrollWidth);

        // .page = lebar penuh A4 (210mm) yg sudah punya padding sendiri => margin html2pdf HARUS 0,
        // kalau diberi margin lagi, halaman 210mm tdk muat & sisi kanan terpotong.
        // .paper = tanpa lebar tetap => tetap pakai margin spt @page print.
        var isFullPage = el.classList.contains('page');
        var margin = isFullPage ? [0, 0, 0, 0] : [8, 10, 8, 10];

        var opt = {
            margin:      margin, // mm: atas, kiri, bawah, kanan
            filename:    pdfFileName(),
            image:       { type: 'jpeg', quality: 0.98 },
            html2canvas: { scale: 2, useCORS: true, scrollX: 0, scrollY: 0, windowWidth: fullWidth },
            // orientasi ikut pilihan Portrait/Landscape (components._print_orientation)
            jsPDF:       { unit: 'mm', format: 'a4', orientation: window.PRINT_ORIENTATION || 'portrait' },
            // avoid 'tbody' => satu grup produk (termasuk sel rowspan) tidak dipotong di tengah saat ganti halaman
            pagebreak:   { mode: ['avoid-all', 'css', 'legacy'], avoid: ['tbody', 'tr', '.signature-section', '.no-break'] }
        };

        html2pdf().set(opt).from(el).save().then(restore).catch(function () {
            restore();
            window.print(); // fallback
        });
    }
</script>
