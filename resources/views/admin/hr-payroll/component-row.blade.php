<tr>
    <td><input type="text" name="settings[components][{{ $i }}][label]" class="form-control form-control-sm" value="{{ $c['label'] ?? '' }}" placeholder="e.g. Basic Salary"></td>
    <td>
        <select name="settings[components][{{ $i }}][type]" class="form-control form-control-sm">
            @foreach(\App\Services\PayrollCalculator::COMPONENT_TYPES as $key => $label)
                <option value="{{ $key }}" {{ ($c['type'] ?? '') === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </td>
    <td><input type="number" step="0.01" min="0" name="settings[components][{{ $i }}][value]" class="form-control form-control-sm" value="{{ $c['value'] ?? '' }}"></td>
    <td class="text-center">
        <input type="hidden" name="settings[components][{{ $i }}][prorate]" value="0">
        <input type="checkbox" name="settings[components][{{ $i }}][prorate]" value="1" {{ (string) ($c['prorate'] ?? '1') === '1' ? 'checked' : '' }}>
    </td>
    <td class="text-center">
        <input type="hidden" name="settings[components][{{ $i }}][pf]" value="0">
        <input type="checkbox" name="settings[components][{{ $i }}][pf]" value="1" {{ (string) ($c['pf'] ?? '0') === '1' ? 'checked' : '' }}>
    </td>
    <td><button type="button" class="btn btn-sm btn-light remove-row"><i class="fas fa-trash text-danger"></i></button></td>
</tr>
