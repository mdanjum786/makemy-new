<div class="hr-section hr-row border rounded p-2 mb-3" data-key="{{ $s }}">
    <div class="d-flex align-items-center mb-2" style="gap:8px;">
        <strong class="hr-section-letter" style="width:20px;"></strong>
        <input type="text" name="data[salary_sections][{{ $s }}][title]" list="dl-section_titles" class="form-control form-control-sm font-weight-bold"
               value="{{ $section['title'] ?? '' }}" placeholder="Section title, e.g. Annual Fixed Compensation">
        <span class="text-nowrap small">Total: <strong class="hr-section-total">0</strong></span>
        <button type="button" class="btn btn-sm btn-outline-secondary hr-copy-row" title="Copy section"><i class="fas fa-copy"></i></button>
        <button type="button" class="btn btn-sm btn-outline-danger hr-remove-row" title="Remove section"><i class="fas fa-times"></i></button>
    </div>
    <div class="hr-section-rows">
        @foreach(($section['rows'] ?? []) as $r => $row)
            @include('admin.hr-document.fields.partials.annexure-row', ['s' => $s, 'r' => $r, 'row' => $row])
        @endforeach
    </div>
    <button type="button" class="btn btn-sm btn-link p-0" onclick="hrAddAnnexureRow(this)"><i class="fas fa-plus"></i> Add component</button>
</div>
