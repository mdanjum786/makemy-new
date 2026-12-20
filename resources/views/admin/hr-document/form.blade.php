@extends('admin.layouts.master-layouts')
@php
    $isEdit = $document->exists;
    // old() first (failed validation), then saved data, then default
    $d = fn ($key, $default = '') => old('data.' . $key, data_get($document->data, $key, $default));
    $checked = fn ($key, $default = '0') => (string) $d($key, $default) === '1' ? 'checked' : '';
    $typeLabel = \App\Models\HrDocument::TYPES[$type];
@endphp
@section('title', ($isEdit ? 'Edit ' : 'New ') . $typeLabel)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap:8px;">
    <h4 class="mb-0"><i class="fas fa-file-signature"></i> {{ $isEdit ? 'Edit' : 'New' }} {{ $typeLabel }}</h4>
    <div>
        @if($isEdit)
            <a href="{{ route('admin.hr-document.print', $document->id) }}" target="_blank" class="btn btn-outline-info btn-sm"><i class="fas fa-eye"></i> Preview</a>
            <a href="{{ route('admin.hr-document.download', [$document->id, 'pdf']) }}" class="btn btn-danger btn-sm"><i class="fas fa-file-pdf"></i> Download PDF</a>
            <a href="{{ route('admin.hr-document.download', [$document->id, 'docx']) }}" class="btn btn-primary btn-sm"><i class="fas fa-file-word"></i> Download Word</a>
            <a href="{{ route('admin.hr-document.create', ['duplicate' => $document->id]) }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-copy"></i> Duplicate</a>
        @endif
        <a href="{{ route('admin.hr-document.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible">{{ session('success') }}<button type="button" class="close" data-dismiss="alert">&times;</button></div>
@endif
@if($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif
@if($companies->isEmpty())
    <div class="alert alert-warning">No HR company found. <a href="{{ route('admin.hr-company.create') }}">Add a company</a> first — its logo, address and signatory are printed on every document.</div>
@endif

{{-- Shared select-or-type suggestion lists --}}
@foreach($suggestions as $key => $values)
    <datalist id="dl-{{ $key }}">
        @foreach($values as $v)<option value="{{ $v }}">@endforeach
    </datalist>
@endforeach
<datalist id="dl-title">
    @foreach(\App\Models\HrDocument::TITLES[$type] as $t)<option value="{{ $t }}">@endforeach
</datalist>

<form method="POST" id="hrDocForm" action="{{ $isEdit ? route('admin.hr-document.update', $document->id) : route('admin.hr-document.store') }}">
    @csrf
    @if($isEdit) @method('PUT') @endif
    <input type="hidden" name="type" value="{{ $type }}">

    <div class="card card-outline card-primary">
        <div class="card-header"><h3 class="card-title">Company &amp; Document</h3></div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 form-group">
                    <label>Company <span class="text-danger">*</span></label>
                    <select name="hr_company_id" id="hr_company_id" class="form-control" required>
                        <option value="">— Select company —</option>
                        @foreach($companies as $c)
                            <option value="{{ $c->id }}"
                                data-city="{{ $c->city }}"
                                data-office="{{ $c->office_address }}"
                                {{ (string) old('hr_company_id', $document->hr_company_id) === (string) $c->id ? 'selected' : '' }}>
                                {{ $c->name }}{{ $c->status ? '' : ' (inactive)' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 form-group">
                    <label>Document Title <small class="text-muted">(select or type)</small></label>
                    <input type="text" name="title" list="dl-title" class="form-control" required value="{{ old('title', $document->title) }}">
                </div>
                <div class="col-md-2 form-group">
                    <label>Reference No.</label>
                    <input type="text" name="reference_no" class="form-control" value="{{ old('reference_no', $document->reference_no) }}">
                </div>
                <div class="col-md-2 form-group">
                    <label>Issue Date</label>
                    <input type="date" name="issue_date" class="form-control" value="{{ old('issue_date', optional($document->issue_date)->format('Y-m-d')) }}">
                </div>
            </div>
        </div>
    </div>

    <div class="card card-outline card-success">
        <div class="card-header"><h3 class="card-title">Employee <small class="text-muted">— pick a user to auto-fill, then edit anything</small></h3></div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Select User (from User table)</label>
                    <select name="user_id" id="user_id" class="form-control" style="width:100%;">
                        @if($selectedUser)
                            <option value="{{ $selectedUser->id }}" selected>{{ $selectedUser->name }} ({{ $selectedUser->email }})</option>
                        @endif
                    </select>
                    <div class="form-check mt-1">
                        <input type="checkbox" class="form-check-input" name="save_to_profile" value="1" id="save_to_profile" {{ old('save_to_profile', '1') ? 'checked' : '' }}>
                        <label class="form-check-label small" for="save_to_profile">Save employee details below back to this user's profile</label>
                    </div>
                </div>
                <div class="col-md-6 form-group">
                    <label>Employee Name <span class="text-danger">*</span></label>
                    <input type="text" name="employee_name" id="f_name" class="form-control" required value="{{ old('employee_name', $document->employee_name) }}">
                </div>
                <div class="col-md-3 form-group">
                    <label>Employee Code</label>
                    <input type="text" name="data[employee_code]" id="f_employee_code" class="form-control" value="{{ $d('employee_code') }}">
                </div>
                <div class="col-md-3 form-group">
                    <label>Email</label>
                    <input type="email" name="data[email]" id="f_email" class="form-control" value="{{ $d('email') }}">
                </div>
                <div class="col-md-3 form-group">
                    <label>Phone</label>
                    <input type="text" name="data[phone]" id="f_phone" class="form-control" value="{{ $d('phone') }}">
                </div>
                <div class="col-md-3 form-group">
                    <label>Father's Name</label>
                    <input type="text" name="data[father_name]" id="f_father_name" class="form-control" value="{{ $d('father_name') }}">
                </div>
                <div class="col-md-6 form-group">
                    <label>Address</label>
                    <textarea name="data[address]" id="f_address" rows="3" class="form-control" placeholder="House no, Street,&#10;City, State - PIN">{{ $d('address') }}</textarea>
                </div>
                <div class="col-md-3 form-group">
                    <label>Designation <small class="text-muted">(select or type)</small></label>
                    <input type="text" name="data[designation]" id="f_designation" list="dl-designation" class="form-control" value="{{ $d('designation') }}" {{ $type === 'experience_letter' ? 'required' : '' }}>
                </div>
                <div class="col-md-3 form-group">
                    <label>Department <small class="text-muted">(select or type)</small></label>
                    <input type="text" name="data[department]" id="f_department" list="dl-department" class="form-control" value="{{ $d('department') }}">
                </div>
            </div>
        </div>
    </div>

    @include('admin.hr-document.fields.' . $type)

    <div class="card card-outline card-purple">
        <div class="card-header d-flex align-items-center">
            <h3 class="card-title">Letter Content <small class="text-muted">— company wording for this document</small></h3>
            <a href="{{ route('admin.hr-template.index', ['company' => $document->hr_company_id]) }}" target="_blank" class="ml-auto small"><i class="fas fa-file-alt"></i> Manage company templates</a>
        </div>
        <div class="card-body">
            <div class="form-group">
                <label>Template</label>
                <select name="data[template_id]" id="f_template" class="form-control" style="max-width:520px;"></select>
                <small class="text-muted">"Standard" uses the built-in wording. A company template loads its text below, which you can change for this document only.</small>
            </div>
            <div id="templateEditor">
                <textarea name="data[template_body]" id="f_template_body">{{ $d('template_body') }}</textarea>
                <small class="text-muted">Placeholders like <code>{employee_name}</code>, <code>{joining_date}</code> and blocks like <code>{signature}</code> are filled in when the PDF / Word file is made.</small>
            </div>
        </div>
    </div>

    <div class="card card-outline card-secondary">
        <div class="card-header"><h3 class="card-title">Signatory &amp; Print Options</h3></div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 form-group">
                    <label>Signatory Name <small class="text-muted">(blank = company default)</small></label>
                    <input type="text" name="data[signatory_name]" list="dl-signatory_name" class="form-control" value="{{ $d('signatory_name') }}">
                </div>
                <div class="col-md-4 form-group">
                    <label>Signatory Designation</label>
                    <input type="text" name="data[signatory_designation]" list="dl-signatory_designation" class="form-control" value="{{ $d('signatory_designation') }}">
                </div>
                <div class="col-md-4 form-group">
                    <label>Letterhead Layout</label>
                    <select name="data[letterhead]" class="form-control">
                        <option value="">Company default</option>
                        @foreach(\App\Models\HrCompany::LAYOUTS as $key => $label)
                            <option value="{{ $key }}" {{ $d('letterhead') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 form-group">
                    <label>Place <small class="text-muted">(blank = company city)</small></label>
                    <input type="text" name="data[place]" id="f_place" list="dl-place" class="form-control" value="{{ $d('place') }}">
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center" style="gap:24px;">
                @foreach(['show_confidential' => '"Private & Confidential" header', 'show_signature' => 'Print signature image', 'show_stamp' => 'Print company seal', 'show_watermark' => 'Add company-name watermark to PDF'] as $flag => $label)
                    <div class="form-check">
                        <input type="hidden" name="data[{{ $flag }}]" value="0">
                        <input type="checkbox" class="form-check-input" name="data[{{ $flag }}]" value="1" id="{{ $flag }}" {{ $checked($flag) }}>
                        <label class="form-check-label" for="{{ $flag }}">{{ $label }}</label>
                    </div>
                @endforeach
                <div class="form-group mb-0">
                    <label for="watermark_style" class="mb-1">Watermark style</label>
                    <select name="data[show_watermark_style]" id="watermark_style" class="form-control form-control-sm">
                        @foreach(\App\Models\HrDocument::WATERMARK_STYLES as $key => $label)
                            <option value="{{ $key }}" {{ $d('show_watermark_style', 'diagonal') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <small class="form-text text-muted mt-2">The watermark is drawn faintly behind the document text on every PDF page. Choose one of five placements/styles above.</small>
        </div>
    </div>

    <div class="card card-outline card-dark">
        <div class="card-header"><h3 class="card-title">Document Properties <small class="text-muted">— saved into the PDF and Word file properties</small></h3></div>
        <div class="card-body">
            <datalist id="dl-author">@foreach($suggestions['author'] ?? [] as $v)<option value="{{ $v }}">@endforeach</datalist>
            <div class="row">
                <div class="col-md-4 form-group">
                    <label>Author <small class="text-muted">(select or type)</small></label>
                    <input type="text" name="author" list="dl-author" class="form-control" value="{{ old('author', $document->author) }}"
                           placeholder="Blank = signatory / company name">
                </div>
                <div class="col-md-4 form-group">
                    <label>Created</label>
                    <input type="datetime-local" name="created_at" step="1" class="form-control" required
                           value="{{ old('created_at', $isEdit ? $document->created_at->format('Y-m-d\TH:i:s') : now()->format('Y-m-d\TH:i:s')) }}">
                </div>
                <div class="col-md-4 form-group">
                    <label>Last Modified</label>
                    <input type="datetime-local" name="updated_at" step="1" class="form-control" required
                           value="{{ old('updated_at', $isEdit ? $document->updated_at->format('Y-m-d\TH:i:s') : now()->format('Y-m-d\TH:i:s')) }}">
                </div>
            </div>
        </div>
    </div>

    <div class="mb-4">
        <button type="submit" name="after_save" value="stay" class="btn btn-success"><i class="fas fa-save"></i> Save</button>
        <button type="submit" name="after_save" value="pdf" class="btn btn-danger"><i class="fas fa-file-pdf"></i> Save &amp; Download PDF</button>
        <button type="submit" name="after_save" value="docx" class="btn btn-primary"><i class="fas fa-file-word"></i> Save &amp; Download Word</button>
    </div>
</form>
@endsection

@push('scripts')
<script>
$(function () {
    // ── Employee picker (searches the users table) ─────────────────────
    const fieldMap = {
        name: '#f_name', email: '#f_email', employee_code: '#f_employee_code', phone: '#f_phone',
        father_name: '#f_father_name', address: '#f_address', designation: '#f_designation',
        department: '#f_department', joining_date: '#f_joining_date', relieving_date: '#f_relieving_date',
        pan_no: '#f_pan_no', uan_no: '#f_uan_no', esic_no: '#f_esic_no', bank_name: '#f_bank_name',
        bank_account_no: '#f_bank_account_no', ifsc_code: '#f_ifsc_code'
    };

    $('#user_id').select2({
        placeholder: 'Search by name, email, phone or employee code…',
        allowClear: true,
        minimumInputLength: 0,
        ajax: {
            url: @json(route('admin.hr-document.users')),
            dataType: 'json',
            delay: 250,
            data: params => ({ q: params.term || '' }),
            processResults: data => data
        }
    }).on('select2:select', function (e) {
        const user = e.params.data.user || {};
        Object.entries(fieldMap).forEach(([key, selector]) => {
            if (user[key]) $(selector).val(user[key]).trigger('change');
        });
    });

    // ── Company change: fill place/city defaults ───────────────────────
    $('#hr_company_id').on('change', function () {
        const opt = $(this).find(':selected');
        if (!$('#f_place').val()) $('#f_place').val(opt.data('city') || '');
        if ($('#f_place_of_work').length && !$('#f_place_of_work').val()) $('#f_place_of_work').val(opt.data('office') || '');
        $(document).trigger('hr:company-changed', [$(this).val()]);
    });

    @if(session('download') && $isEdit)
        window.location.href = @json(route('admin.hr-document.download', [$document->id, session('download')]));
    @endif
});

// ── Company wording templates ─────────────────────────────────────
const hrTemplates = @json($templates);
const hrTemplateSelected = @json((string) $d('template_id'));

function hrTemplateOptions(companyId, selected) {
    const list = hrTemplates[companyId] || [];
    const esc = t => $('<div>').text(t).html();
    let html = '<option value="">Standard (built-in wording)</option>';
    list.forEach(t => {
        html += '<option value="' + t.id + '"' + (String(t.id) === String(selected) ? ' selected' : '') + '>' + esc(t.name) + (t.is_default ? ' (default)' : '') + '</option>';
    });
    $('#f_template').html(html);
    $('#templateEditor').toggle(!!$('#f_template').val());
}

function hrLoadTemplate(id, companyId) {
    const t = (hrTemplates[companyId] || []).find(x => String(x.id) === String(id));
    $('#f_template_body').summernote('code', t ? t.body : '');
    $('#templateEditor').toggle(!!t);
}

$(function () {
    $('#f_template_body').summernote({ height: 420 });
    hrTemplateOptions($('#hr_company_id').val(), hrTemplateSelected);

    $('#f_template').on('change', function () {
        const current = $('#f_template_body').summernote('code');
        if ($.trim($('<div>').html(current).text()) && !confirm('Load this template? Changes made to the text below will be replaced.')) return;
        hrLoadTemplate(this.value, $('#hr_company_id').val());
    });

    // New company: offer its templates and load its default
    $(document).on('hr:company-changed', function (e, companyId) {
        const def = (hrTemplates[companyId] || []).find(t => t.is_default);
        hrTemplateOptions(companyId, def ? def.id : '');
        hrLoadTemplate(def ? def.id : '', companyId);
    });
});
// Generic "add row" for dynamic tables: clones <template> and swaps __KEY__ for a unique index
let hrRowSeq = Date.now();
function hrAddRow(templateId, containerSelector, replacements) {
    let html = document.getElementById(templateId).innerHTML.replace(/__KEY__/g, ++hrRowSeq);
    Object.entries(replacements || {}).forEach(([k, v]) => { html = html.replace(new RegExp(k, 'g'), v); });
    $(containerSelector).append(html);
}
$(document).on('click', '.hr-copy-row', function () {
    const source = $(this).closest('.hr-row');
    const clone = source.clone();
    const key = ++hrRowSeq;

    if (source.hasClass('hr-section')) {
        const oldKey = source.attr('data-key');
        clone.attr('data-key', key).data('key', key);
        clone.find('[name]').each(function () {
            this.name = this.name.split('[salary_sections][' + oldKey + ']').join('[salary_sections][' + key + ']');
        });
    } else {
        clone.find('[name]').each(function () {
            this.name = this.name.replace(/\[(\d+)\](?=\[[^\]]+\]$)/, '[' + key + ']');
        });
    }

    source.after(clone);
    $(document).trigger('hr:recalc');
});
$(document).on('click', '.hr-remove-row', function () {
    $(this).closest('.hr-row').remove();
    $(document).trigger('hr:recalc');
});
$(document).on('input change', '.hr-calc', function () { $(document).trigger('hr:recalc'); });

// POST helper for the payroll JSON endpoints (adds CSRF + selected company)
function hrPayroll(url, payload) {
    return $.ajax({
        url: url, method: 'POST', dataType: 'json',
        data: Object.assign({ _token: @json(csrf_token()), hr_company_id: $('#hr_company_id').val() }, payload)
    });
}

function hrMoney(n) { return Math.round(n || 0).toLocaleString('en-US'); }
</script>
@endpush
