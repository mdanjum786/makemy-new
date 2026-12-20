@extends('admin.layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Announcements</h4>
        <a href="{{ route('admin.announcement.create') }}" class="btn btn-primary">Add Announcement</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Message</th>
                <th>Active</th>
                <th>Starts At</th>
                <th>Ends At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($announcements as $ann)
            <tr>
                <td>{{ $ann->id }}</td>
                <td>{{ $ann->title }}</td>
                <td style="max-width:400px">{{ Str::limit($ann->message, 120) }}</td>
                <td>{{ $ann->is_active ? 'Yes' : 'No' }}</td>
                <td>{{ $ann->starts_at? $ann->starts_at->format('Y-m-d') : '' }}</td>
                <td>{{ $ann->ends_at? $ann->ends_at->format('Y-m-d') : '' }}</td>
                <td>
                    <a href="{{ route('admin.announcement.edit', $ann->id) }}" class="btn btn-sm btn-secondary">Edit</a>
                    <form action="{{ route('admin.announcement.delete', $ann->id) }}" method="POST" style="display:inline-block">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form>
                    @if(!$ann->is_active)
                    <form action="{{ route('admin.announcement.activate', $ann->id) }}" method="POST" style="display:inline-block">@csrf<button class="btn btn-sm btn-success">Activate</button></form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
