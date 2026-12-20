{{-- Body only: HrDocumentExporter adds the Word header/footer natively --}}
@if($templateHtml)
            {!! $templateHtml !!}
        @else
            @include('admin.hr-document.print.' . $document->type)
        @endif
