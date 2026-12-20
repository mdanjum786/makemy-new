<div class="hr-row d-flex mb-1" style="gap:8px;">
    <input type="text" name="data[salary_sections][{{ $s }}][rows][{{ $r }}][label]" list="dl-annexure_labels" class="form-control form-control-sm"
           value="{{ $row['label'] ?? '' }}" placeholder="Component (select or type)">
    <input type="number" step="1" name="data[salary_sections][{{ $s }}][rows][{{ $r }}][amount]" class="form-control form-control-sm hr-amount hr-calc text-right"
           style="max-width:180px;" value="{{ $row['amount'] ?? '' }}" placeholder="Annual amount">
    <button type="button" class="btn btn-sm btn-light hr-copy-row" title="Copy row"><i class="fas fa-copy"></i></button>
    <button type="button" class="btn btn-sm btn-light hr-remove-row" title="Remove"><i class="fas fa-trash text-danger"></i></button>
</div>
