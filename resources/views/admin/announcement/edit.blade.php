@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h4>Edit Announcement</h4>

    <form method="POST" action="{{ route('admin.announcement.update', $announcement->id) }}">
        @csrf
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $announcement->title) }}">
        </div>
        <div class="mb-3">
            <label>Message</label>
            <textarea name="message" class="form-control" required>{{ old('message', $announcement->message) }}</textarea>
        </div>
        <div class="mb-3">
            <label>Starts At</label>
            <input type="date" name="starts_at" class="form-control" value="{{ optional($announcement->starts_at)->format('Y-m-d') }}">
        </div>
        <div class="mb-3">
            <label>Ends At</label>
            <input type="date" name="ends_at" class="form-control" value="{{ optional($announcement->ends_at)->format('Y-m-d') }}">
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" name="is_active" class="form-check-input" id="is_active" {{ $announcement->is_active ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active">Active</label>
        </div>
        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
