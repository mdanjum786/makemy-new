<div class="card card-outline card-warning">
    <div class="card-header"><h3 class="card-title">Service Details</h3></div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 form-group">
                <label>Letter Type</label>
                <select name="data[letter_mode]" id="f_letter_mode" class="form-control">
                    @foreach(['experience_relieving' => 'Experience + Relieving (resignation accepted)', 'experience' => 'Experience only', 'relieving' => 'Relieving only'] as $mode => $label)
                        <option value="{{ $mode }}" {{ $d('letter_mode') === $mode ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 form-group">
                <label>Date of Joining</label>
                <input type="date" name="data[joining_date]" id="f_joining_date" class="form-control" value="{{ $d('joining_date') }}" required>
            </div>
            <div class="col-md-2 form-group">
                <label>Last Working Day</label>
                <input type="date" name="data[relieving_date]" id="f_relieving_date" class="form-control" value="{{ $d('relieving_date') }}" required>
            </div>
            <div class="col-md-2 form-group">
                <label>Resignation Date <small class="text-muted">(optional)</small></label>
                <input type="date" name="data[resignation_date]" class="form-control" value="{{ $d('resignation_date') }}">
            </div>
            <div class="col-md-2 form-group">
                <label>Salutation</label>
                <select name="data[salutation]" class="form-control">
                    @foreach(['' => '(none)', 'Mr.' => 'Mr.', 'Ms.' => 'Ms.', 'Mrs.' => 'Mrs.', 'Dr.' => 'Dr.'] as $val => $label)
                        <option value="{{ $val }}" {{ $d('salutation') === $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 form-group">
                <label>Closing remark</label>
                <input type="text" name="data[closing_remark]" class="form-control" value="{{ $d('closing_remark') }}">
            </div>
            <div class="col-md-6 form-group">
                <label>Wishes line</label>
                <input type="text" name="data[wishes]" class="form-control" value="{{ $d('wishes') }}">
            </div>
            <div class="col-12 form-group">
                <label>Additional paragraph <small class="text-muted">(optional — e.g. conduct, responsibilities)</small></label>
                <textarea name="data[additional_text]" rows="3" class="form-control">{{ $d('additional_text') }}</textarea>
            </div>
        </div>
    </div>
</div>
