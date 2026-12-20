@php
    $sections = old('data.salary_sections', data_get($document->data, 'salary_sections', []));
    $terms    = old('data.terms', data_get($document->data, 'terms'))
                ?: ($companyTerms[$document->hr_company_id] ?? \App\Models\HrCompany::builtInTerms());
@endphp

<div class="card card-outline card-warning">
    <div class="card-header"><h3 class="card-title">Appointment Terms</h3></div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3 form-group">
                <label>Joining / Effective Date</label>
                <input type="date" name="data[joining_date]" id="f_joining_date" class="form-control" value="{{ $d('joining_date') }}">
            </div>
            <div class="col-md-5 form-group">
                <label>Place of Work <small class="text-muted">(select or type)</small></label>
                <input type="text" name="data[place_of_work]" id="f_place_of_work" list="dl-place_of_work" class="form-control" value="{{ $d('place_of_work') }}">
            </div>
            <div class="col-md-4 form-group">
                <label>Reporting To</label>
                <input type="text" name="data[reporting_to]" list="dl-reporting_to" class="form-control" value="{{ $d('reporting_to', 'the respective Supervisor or Manager') }}">
            </div>
            <div class="col-md-2 form-group">
                <label>Probation (months)</label>
                <select name="data[probation_months]" class="form-control">
                    @foreach(['0', '1', '2', '3', '6', '12'] as $m)
                        <option value="{{ $m }}" {{ (string) $d('probation_months') === $m ? 'selected' : '' }}>{{ $m === '0' ? 'No probation' : $m }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 form-group">
                <label>Notice in probation (days)</label>
                <input type="number" min="0" name="data[probation_notice_days]" class="form-control" value="{{ $d('probation_notice_days') }}">
            </div>
            <div class="col-md-2 form-group">
                <label>Notice period (days)</label>
                <select name="data[notice_period_days]" class="form-control">
                    @foreach(['15', '30', '45', '60', '90'] as $n)
                        <option value="{{ $n }}" {{ (string) $d('notice_period_days') === $n ? 'selected' : '' }}>{{ $n }} days</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 form-group">
                <label>Working hours</label>
                <input type="text" name="data[working_hours]" list="dl-working_hours" class="form-control" value="{{ $d('working_hours') }}">
            </div>
            <div class="col-md-2 form-group">
                <label>Retirement age</label>
                <input type="number" min="0" name="data[retirement_age]" class="form-control" value="{{ $d('retirement_age') }}">
            </div>
            <div class="col-md-2 form-group">
                <label>Non-compete (months)</label>
                <input type="number" min="0" name="data[non_compete_months]" class="form-control" value="{{ $d('non_compete_months') }}">
            </div>
        </div>
    </div>
</div>

<div class="card card-outline card-info">
    <div class="card-header d-flex align-items-center">
        <h3 class="card-title">Annexure I — Annual Compensation (INR)</h3>
        <button type="button" class="btn btn-sm btn-outline-primary ml-auto" onclick="hrAddSection()"><i class="fas fa-plus"></i> Add Section</button>
    </div>
    <div class="card-body">
        <div class="form-row align-items-end p-2 mb-3 rounded" style="background:#eef5ff;">
            <div class="col-md-5">
                <label class="small mb-0">Annual CTC</label>
                <input type="number" min="0" step="1" id="annexure_ctc" class="form-control form-control-sm" placeholder="e.g. 277176">
            </div>
            <div class="col-md-4">
                <button type="button" class="btn btn-sm btn-primary btn-block" id="annexureSplitBtn"><i class="fas fa-magic"></i> Auto-split into Annexure</button>
            </div>
            <small class="col-12 text-muted mt-1">Builds sections A/B/C from this company's <a href="{{ route('admin.hr-payroll.settings', ['company' => $document->hr_company_id]) }}" target="_blank">Payroll Settings</a>; edit rows afterwards if needed.</small>
        </div>

        <div id="sections">
            @foreach($sections as $s => $section)
                @include('admin.hr-document.fields.partials.annexure-section', ['s' => $s, 'section' => $section])
            @endforeach
        </div>

        <div class="row align-items-end mt-3">
            <div class="col-md-3 form-group">
                <label>Calculated Annual CTC</label>
                <div class="form-control bg-light font-weight-bold" id="ctc_total">0</div>
            </div>
            <div class="col-md-3 form-group">
                <label>Override CTC <small class="text-muted">(optional)</small></label>
                <input type="number" step="1" min="0" name="data[annual_ctc]" class="form-control hr-calc" value="{{ $d('annual_ctc') }}" placeholder="Leave blank to use total">
            </div>
            <div class="col-md-6 form-group">
                <label>CTC in words</label>
                <div class="form-control bg-light" id="ctc_words" style="height:auto;min-height:38px;"></div>
            </div>
            <div class="col-12 form-group">
                <label>Annexure notes <small class="text-muted">(one per line)</small></label>
                <textarea name="data[salary_notes]" rows="4" class="form-control">{{ $d('salary_notes') }}</textarea>
            </div>
        </div>
    </div>
</div>

<div class="card card-outline card-dark">
    <div class="card-header d-flex align-items-center">
        <h3 class="card-title">Pages &amp; Employment Agreement</h3>
        <button type="button" class="btn btn-sm btn-outline-secondary ml-auto" id="loadCompanyTerms"><i class="fas fa-sync"></i> Load company template</button>
    </div>
    <div class="card-body">
        <div class="d-flex flex-wrap mb-3" style="gap:24px;">
            @foreach(['include_annexure' => 'Annexure I (salary)', 'include_agreement' => 'Employment Agreement', 'include_acceptance' => 'Acceptance Confirmation page'] as $flag => $label)
                <div class="form-check">
                    <input type="hidden" name="data[{{ $flag }}]" value="0">
                    <input type="checkbox" class="form-check-input" name="data[{{ $flag }}]" value="1" id="{{ $flag }}" {{ $checked($flag, '1') }}>
                    <label class="form-check-label" for="{{ $flag }}">{{ $label }}</label>
                </div>
            @endforeach
        </div>
        <p class="small text-muted mb-1">Placeholders such as <code>{employee_name}</code>, <code>{designation}</code>, <code>{joining_date}</code>, <code>{notice_period_days}</code> are filled in when printing.</p>
        <textarea name="data[terms]" id="f_terms">{{ $terms }}</textarea>
    </div>
</div>

<template id="tpl-section">
    @include('admin.hr-document.fields.partials.annexure-section', ['s' => '__KEY__', 'section' => ['title' => '', 'rows' => [['label' => '', 'amount' => '']]]])
</template>
<template id="tpl-annexure-row">
    @include('admin.hr-document.fields.partials.annexure-row', ['s' => '__SEC__', 'r' => '__KEY__', 'row' => ['label' => '', 'amount' => '']])
</template>

@push('scripts')
<script>
const companyTerms = @json($companyTerms);

function hrAddSection() { hrAddRow('tpl-section', '#sections'); hrRecalcAnnexure(); }
function hrAddAnnexureRow(btn) {
    const sec = $(btn).closest('.hr-section');
    hrAddRow('tpl-annexure-row', sec.find('.hr-section-rows'), { '__SEC__': sec.data('key') });
}

function hrNumberToWords(num) {
    num = Math.round(num || 0);
    if (num <= 0) return 'Zero Rupees Only';
    const ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
    const tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
    const two = n => n < 20 ? ones[n] : tens[Math.floor(n / 10)] + (n % 10 ? '-' + ones[n % 10] : '');
    const words = n => {
        const parts = [];
        [[10000000, 'Crore'], [100000, 'Lakh'], [1000, 'Thousand']].forEach(([div, label]) => {
            if (n >= div) { const c = Math.floor(n / div); parts.push((c > 99 ? words(c) : two(c)) + ' ' + label); n %= div; }
        });
        if (n >= 100) { const h = Math.floor(n / 100); n %= 100; parts.push(ones[h] + ' Hundred' + (n ? ' and ' + two(n) : '')); }
        else if (n > 0) parts.push(two(n));
        return parts.join(', ');
    };
    return words(num) + ' Rupees Only';
}

function hrRecalcAnnexure() {
    let grand = 0;
    $('.hr-section').each(function (i) {
        let total = 0;
        $(this).find('.hr-amount').each(function () { total += parseFloat($(this).val()) || 0; });
        $(this).find('.hr-section-letter').text(String.fromCharCode(65 + i));
        $(this).find('.hr-section-total').text(hrMoney(total));
        grand += total;
    });
    const override = parseFloat($('[name="data[annual_ctc]"]').val()) || 0;
    const ctc = override > 0 ? override : grand;
    $('#ctc_total').text(hrMoney(grand) + (override > 0 && override !== grand ? '  (override: ' + hrMoney(override) + ')' : ''));
    $('#ctc_words').text(hrNumberToWords(ctc));
}

$(function () {
    $('#f_terms').summernote({ height: 450 });

    $(document).on('hr:recalc', hrRecalcAnnexure);
    hrRecalcAnnexure();

    $('#annexureSplitBtn').on('click', function () {
        const annual = parseFloat($('#annexure_ctc').val()) || 0;
        if (!$('#hr_company_id').val()) return Swal.fire('Select a company first');
        if (!annual) return Swal.fire('Enter the annual CTC');

        hrPayroll(@json(route('admin.hr-payroll.split')), {
            amount: annual / 12, mode: 'ctc', format: 'annexure', annual_ctc: annual
        }).done(function (r) {
            $('#sections').empty();
            r.annexure.forEach(function (section) {
                hrAddRow('tpl-section', '#sections');
                const sec = $('#sections .hr-section').last();
                sec.find('input[name$="[title]"]').val(section.title);
                sec.find('.hr-section-rows').empty();
                section.rows.forEach(function (row) {
                    hrAddRow('tpl-annexure-row', sec.find('.hr-section-rows'), { '__SEC__': sec.data('key') });
                    const el = sec.find('.hr-section-rows .hr-row').last();
                    el.find('input[name$="[label]"]').val(row.label);
                    el.find('input[name$="[amount]"]').val(row.amount);
                });
            });
            $('[name="data[annual_ctc]"]').val('');
            hrRecalcAnnexure();
        });
    });

    function loadTerms(companyId) {
        if (companyTerms[companyId]) $('#f_terms').summernote('code', companyTerms[companyId]);
    }
    $('#loadCompanyTerms').on('click', function () {
        const id = $('#hr_company_id').val();
        if (!id) return Swal.fire('Select a company first');
        if (confirm('Replace the current agreement text with this company\'s template?')) loadTerms(id);
    });
    // New document: follow the company template until the admin edits it
    let lastLoaded = $('#f_terms').summernote('code');
    $(document).on('hr:company-changed', function (e, id) {
        if ($('#f_terms').summernote('code') === lastLoaded) { loadTerms(id); lastLoaded = $('#f_terms').summernote('code'); }
    });
});
</script>
@endpush
