{{-- Block {agreement}: the document's Employment Agreement text with placeholders filled --}}
@if(trim(strip_tags((string) $document->field('terms', ''))) !== '')
<div class="agreement">
    {!! app(\App\Services\HrTemplateRenderer::class)->fillText($document, $document->field('terms')) !!}
</div>
@endif
