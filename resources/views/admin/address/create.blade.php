@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h4>Add Address</h4>

    <form method="POST" action="{{ route('admin.address.store') }}">
        @csrf
        <div class="mb-3">
            <label>Address</label>
            <textarea name="address" class="form-control" required>{{ old('address') }}</textarea>
        </div>
        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
        </div>
        <div class="mb-3">
            <label>WhatsApp No</label>
            <input type="text" name="whatsapp_no" class="form-control" value="{{ old('whatsapp_no') }}">
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}">
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" name="status" class="form-check-input" id="status" {{ old('status', true) ? 'checked' : '' }}>
            <label class="form-check-label" for="status">Active</label>
        </div>
        <button class="btn btn-primary">Save</button>
    </form>
</div>
@endsection
