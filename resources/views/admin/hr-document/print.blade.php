@php
    // $mode: 'screen' (browser preview) or 'pdf' (dompdf). Variables come from HrDocumentExporter::viewData().
    $isPdf = $mode === 'pdf';
    $serif = $isPdf ? '"DejaVu Serif", serif' : '"Sorts Mill Goudy", Georgia, "Times New Roman", serif';
    $sans  = $isPdf ? '"DejaVu Sans", sans-serif' : 'Lato, Arial, sans-serif';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $meta['title'] }}</title>
<meta name="author" content="{{ $meta['author'] }}">
@unless($isPdf)
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Sorts+Mill+Goudy&family=Lato:wght@400;700&display=swap" rel="stylesheet">
@endunless
<style>
    * { box-sizing: border-box; }
    body { margin: 0; color: #222; font-family: {!! $serif !!}; font-size: {{ $isPdf ? '11.5px' : '13.5px' }}; line-height: 1.45; }

    .lh-header { width: 100%; border-collapse: collapse; }
    .lh-header td { vertical-align: top; padding: 0; }
    .lh-header .confidential { text-align: center; vertical-align: bottom; font-family: "Times New Roman", serif; font-size: 12px; padding-bottom: 4px; }
    .lh-header .logo { text-align: right; }
    .lh-header .logo img { max-height: 60px; max-width: 200px; }
    .lh-header .logo .name { font-family: {!! $sans !!}; font-weight: 700; font-size: 20px; color: {{ $color }}; }

    .lh-details { margin-top: 4px; font-family: {!! $sans !!}; font-size: 9px; color: #444; line-height: 1.35; }

    /* Letterhead "logo_left" */
    .lh2-header { font-family: {!! $isPdf ? '"DejaVu Sans", sans-serif' : 'Calibri, Carlito, Arial, sans-serif' !!}; font-size: {{ $isPdf ? '10px' : '12.5px' }}; color: #222; line-height: 1.55; }
    .lh2-logo { max-height: 70px; max-width: 260px; display: block; margin-bottom: 8px; }
    .lh2-name { font-weight: 700; font-size: 22px; color: {{ $color }}; margin-bottom: 6px; }
    .lh2-rule { border-top: 2.5px solid #000; margin-top: 4px; }
    .lh2-confidential { text-align: right; font-size: 10px; color: #555; margin-top: 2px; }
    .company-footer { border-top: 1px solid #c8c8c8; padding-top: 5px; font-family: {!! $sans !!}; font-size: {{ $isPdf ? '8px' : '10px' }}; line-height: 1.45; color: #555; }
    .company-footer-table { width: 100%; border-collapse: collapse; }
    .company-footer-table td { padding: 0; vertical-align: middle; }
    .company-footer-logo { width: 110px; }
    .company-footer-logo-right { text-align: right; }
    .company-footer-logo img { max-width: 110px; max-height: 30px; }
    .company-footer-name { font-weight: 700; font-size: {{ $isPdf ? '9px' : '11px' }}; }
    .company-footer-sep { color: #aaa; padding: 0 4px; }
    .company-footer a { color: inherit; text-decoration: none; }
    @if($isPdf)
    .pdf-watermark { position: fixed; z-index: 0; color: #b8b8b8; opacity: .16; font-family: "DejaVu Sans", sans-serif; font-weight: bold; pointer-events: none; }
    .pdf-watermark-diagonal { top: 43%; left: -20%; width: 140%; text-align: center; font-size: 44px; transform: rotate(-35deg); }
    .pdf-watermark-center { top: 46%; left: 0; width: 100%; text-align: center; font-size: 38px; }
    .pdf-watermark-pattern { top: 18%; left: -20%; width: 140%; text-align: center; font-size: 30px; line-height: 3.2; transform: rotate(-35deg); }
    .pdf-watermark-top { top: 14%; left: 0; width: 100%; text-align: center; font-size: 22px; }
    .pdf-watermark-bottom { bottom: 14%; left: 0; width: 100%; text-align: center; font-size: 22px; }
    .pdf-header-content, .content { position: relative; z-index: 1; }
    @endif
    .content p { margin: 0 0 10px; text-align: justify; }
    .content h3 { text-align: center; font-size: 14px; margin: 6px 0 12px; }
    .content h4 { font-size: 12.5px; margin: 12px 0 5px; }
    .title { text-align: center; font-weight: 700; text-decoration: underline; font-size: 14px; margin: 4px 0 16px; }
    .page-break { page-break-before: always; }
    .sign { page-break-inside: avoid; }
    .sign td { vertical-align: bottom; padding: 0 20px 0 0; }
    .sign img.sig { height: 50px; display: block; margin: 4px 0; }
    .sign img.stamp { height: 80px; }

    table.grid { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
    table.grid td, table.grid th { border: 1px solid #333; padding: 2px 8px; font-size: {{ $isPdf ? '11px' : '13px' }}; vertical-align: top; }
    table.grid .num { text-align: right; font-family: {!! $sans !!}; white-space: nowrap; }
    table.grid .head { text-align: center; font-weight: 700; }
    table.grid .total td { font-weight: 700; }
    table.grid .indent { padding-left: 22px; }
    table.grid .gap td { border-left: 0; border-right: 0; height: 10px; padding: 0; }

@if($isPdf)
    @page { margin: 18mm 16mm 24mm; }
    .lh-header, .lh2-header { margin-bottom: 8mm; }
    .company-footer { position: fixed; left: 0; right: 0; bottom: -14mm; height: 13mm; }
@else
    body { background: #e9ecef; }
    .toolbar { position: sticky; top: 0; z-index: 10; background: #343a40; padding: 10px; text-align: center; }
    .toolbar a { display: inline-block; background: {{ $color }}; color: #fff; padding: 8px 18px; border-radius: 4px; font-size: 14px; text-decoration: none; margin: 4px; font-family: Lato, Arial, sans-serif; }
    .toolbar a.secondary { background: #6c757d; }
    .toolbar .meta { color: #ccc; font: 12px Lato, Arial, sans-serif; margin-top: 4px; }
    .sheet { background: #fff; width: 210mm; max-width: 100%; margin: 20px auto; padding: 10mm 16mm; box-shadow: 0 2px 12px rgba(0,0,0,.15); }
    .sheet .lh-header { margin-bottom: 8mm; }
    .sheet .lh2-header { margin-bottom: 8mm; }
    .sheet { display: flex; flex-direction: column; min-height: 297mm; }
    .sheet .content { flex: 1 0 auto; }
    .sheet .company-footer { margin-top: 12mm; }
    .page-break { border-top: 2px dashed #ccc; margin: 24px -16mm; }
@endif
</style>
</head>
<body>
@if($isPdf)
    @if($watermarkEnabled)
        <div class="pdf-watermark pdf-watermark-{{ $watermarkStyle }}">
            @if($watermarkStyle === 'pattern')
                @for($i = 0; $i < 4; $i++)
                    <div>{{ $watermarkText }}</div>
                @endfor
            @else
                {{ $watermarkText }}
            @endif
        </div>
    @endif
    <div class="pdf-header-content">@include('admin.hr-document.print._header')</div>
    <div class="content">
        @if($templateHtml)
            {!! $templateHtml !!}
        @else
            @include('admin.hr-document.print.' . $document->type)
        @endif
    </div>
    @include('admin.hr-document.print._footer')
@else
    <div class="toolbar">
        <a href="{{ route('admin.hr-document.download', [$document->id, 'pdf']) }}"><i>&#8681;</i> Download PDF</a>
        <a href="{{ route('admin.hr-document.download', [$document->id, 'docx']) }}"><i>&#8681;</i> Download Word</a>
        <a class="secondary" href="{{ route('admin.hr-document.edit', $document->id) }}">Edit</a>
        <div class="meta">Author: {{ $meta['author'] }} · Created: {{ $meta['created']->format('d M Y, h:i A') }} · Modified: {{ $meta['modified']->format('d M Y, h:i A') }}</div>
    </div>
    <div class="sheet">
        @include('admin.hr-document.print._header')
        <div class="content">
            @if($templateHtml)
            {!! $templateHtml !!}
        @else
            @include('admin.hr-document.print.' . $document->type)
        @endif
        </div>
        @include('admin.hr-document.print._footer')
    </div>
@endif
</body>
</html>
