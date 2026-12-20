@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h4>Add Announcement</h4>

    <form method="POST" action="{{ route('admin.announcement.store') }}">
        @csrf
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}">
        </div>
        <div class="mb-3">
            <label>Message</label>
            <textarea name="message" class="form-control" required>{{ old('message') }}</textarea>
        </div>
        <div class="mb-3">
            <label>Starts At</label>
            <input type="date" name="starts_at" class="form-control" value="{{ old('starts_at') }}">
        </div>
        <div class="mb-3">
            <label>Ends At</label>
            <input type="date" name="ends_at" class="form-control" value="{{ old('ends_at') }}">
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" name="is_active" class="form-check-input" id="is_active" {{ old('is_active') ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active">Active</label>
        </div>
        <button class="btn btn-primary">Save</button>
    </form>
</div>
@endsection
