@extends('admin.layouts.master-layouts')
@php $isEdit = $template->exists; @endphp
@section('title', ($isEdit ? 'Edit' : 'Add') . ' Document Template')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="fas fa-file-alt"></i> {{ $isEdit ? 'Edit' : 'Add' }} Template — {{ $company->name }}</h4>
    <a href="{{ route('admin.hr-template.index', ['company' => $company->id]) }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
</div>

@if($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<form method="POST" action="{{ $isEdit ? route('admin.hr-template.update', $template->id) : route('admin.hr-template.store') }}">
    @csrf
    @if($isEdit) @method('PUT') @endif
    <input type="hidden" name="hr_company_id" value="{{ $company->id }}">

    <div class="row">
        <div class="col-lg-8">
            <div class="card card-outline card-primary">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>Document Type</label>
                            <select name="type" id="t_type" class="form-control">
                                @foreach(\App\Models\HrDocument::TYPES as $key => $label)
                                    <option value="{{ $key }}" {{ old('type', $template->type) === $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-5 form-group">
                            <label>Template Name</label>
                            <input type="text" name="name" class="form-control" required value="{{ old('name', $template->name) }}" placeholder="e.g. Offer Letter – Tech roles">
                        </div>
                        <div class="col-md-3 form-group d-flex align-items-end">
                            <div class="form-check mb-2">
                                <input type="hidden" name="is_default" value="0">
                                <input type="checkbox" class="form-check-input" name="is_default" value="1" id="is_default" {{ old('is_default', $template->is_default) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_default">Default for this type</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-inline mb-2">
                        <label class="mr-2 small">Start from:</label>
                        <select id="t_starter" class="form-control form-control-sm mr-2"></select>
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="loadStarter"><i class="fas fa-file-import"></i> Load starter text</button>
                    </div>

                    <textarea name="body" id="t_body">{{ old('body', $template->body) }}</textarea>
                    <small class="text-muted">Click a placeholder on the right to insert it. Put block placeholders (tables, signature, page break) on their own line.<br>Wrap optional text in <code>[[ ]]</code> to hide it when a value is empty, e.g. <code>[[ (Employee Code: {employee_code})]]</code>.</small>
                </div>
            </div>
            <button type="submit" class="btn btn-success mb-4"><i class="fas fa-save"></i> Save Template</button>
        </div>

        <div class="col-lg-4">
            <div class="card card-outline card-info" style="position:sticky;top:10px;max-height:85vh;overflow:auto;">
                <div class="card-header"><h3 class="card-title">Placeholders</h3></div>
                <div class="card-body p-2" id="catalog"></div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
const starters = @json($starters);
const catalogs = @json($catalogs);

function renderCatalog(type) {
    const esc = t => $('<div>').text(t).html();
    let html = '';
    Object.entries(catalogs[type] || {}).forEach(([group, items]) => {
        if (!Object.keys(items).length) return;
        html += '<div class="small font-weight-bold text-uppercase text-muted mt-2">' + esc(group) + '</div>';
        Object.entries(items).forEach(([key, help]) => {
            html += '<a href="#" class="d-block small ph" data-ph="{' + key + '}" title="' + esc(help) + '"><code>{' + key + '}</code> <span class="text-muted">' + esc(help) + '</span></a>';
        });
    });
    $('#catalog').html(html);

    $('#t_starter').html(Object.entries(starters[type] || {}).map(([key, s]) =>
        '<option value="' + key + '">' + esc(s.name) + '</option>').join(''));
}

$(function () {
    $('#t_body').summernote({ height: 520 });
    renderCatalog($('#t_type').val());
    $('#t_type').on('change', function () { renderCatalog(this.value); });

    $(document).on('click', '.ph', function (e) {
        e.preventDefault();
        $('#t_body').summernote('focus');
        $('#t_body').summernote('restoreRange');
        $('#t_body').summernote('insertText', $(this).data('ph'));
    });

    $(document).on('mousedown', '.ph', function () {
        $('#t_body').summernote('saveRange');
    });

    $('#loadStarter').on('click', function () {
        const s = (starters[$('#t_type').val()] || {})[$('#t_starter').val()];
        if (!s) return;
        if (confirm('Replace the current text with the starter "' + s.name + '"?')) {
            $('#t_body').summernote('code', s.body);
            if (!$('[name=name]').val()) $('[name=name]').val(s.name);
        }
    });
});
</script>
@endpush
