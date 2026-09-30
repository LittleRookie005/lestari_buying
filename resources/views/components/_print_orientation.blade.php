{{--
    Pilihan orientasi cetak (Portrait / Landscape) — tampil di layar saja, hilang saat dicetak.

    Pakai di halaman cetak, tepat setelah @include('components._print_actions'):
        @include('components._print_orientation')
    Opsional, di atas file (bila halaman butuh $isLandscape untuk layout-nya sendiri):
        @php $isLandscape = request('orientation', 'portrait') === 'landscape'; @endphp
    Default landscape: @include('components._print_orientation', ['default' => 'landscape'])

    Partial ini:
      - menimpa @page size (margin tetap ikut @page halaman),
      - saat landscape melebarkan .page/.paper ke 297mm,
      - memberi tahu exportAsPdf() (html2pdf di _print_actions) orientasi yang dipakai.
--}}
@php
    $isLandscape = $isLandscape ?? (request('orientation', $default ?? 'portrait') === 'landscape');
@endphp

<div class="orientation-toggle no-print">
    <span class="ot-label">Layout · 版式:</span>
    <a href="{{ request()->fullUrlWithQuery(['orientation' => 'portrait']) }}"
       class="{{ !$isLandscape ? 'active' : '' }}">Portrait · 竖版</a>
    <a href="{{ request()->fullUrlWithQuery(['orientation' => 'landscape']) }}"
       class="{{ $isLandscape ? 'active' : '' }}">Landscape · 横版</a>
</div>

<style>
    .orientation-toggle {
        display: flex; align-items: center; justify-content: center; gap: 8px;
        padding: 10px 16px; font-size: 12px; color: #555;
        font-family: 'Segoe UI', Tahoma, sans-serif;
    }
    .orientation-toggle .ot-label { font-weight: 600; }
    .orientation-toggle a {
        text-decoration: none; padding: 4px 14px;
        border: 1px solid #ccc; border-radius: 5px;
        color: #333; background: #f7f7f7; transition: .15s;
    }
    .orientation-toggle a:hover { background: #eee; }
    .orientation-toggle a.active { background: #222; color: #fff; border-color: #222; }

    @page { size: A4 {{ $isLandscape ? 'landscape' : 'portrait' }}; }

    @if($isLandscape)
    /* Lebar kertas landscape untuk layout yang mengunci .page/.paper di 210mm */
    .page, .paper { width: auto !important; max-width: 297mm !important; min-height: 0 !important; }
    @media print { .page, .paper { width: 100% !important; max-width: none !important; } }
    @endif

    @media print { .orientation-toggle { display: none !important; } }
</style>
<script>window.PRINT_ORIENTATION = '{{ $isLandscape ? 'landscape' : 'portrait' }}';</script>
