@extends('admin.layouts.master-layouts')

@section('title', 'Internship Programs')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-briefcase"></i> Internship Programs</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.internship-program.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Add New Program
                        </a>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @forelse($programs as $program)
                <div class="card card-outline card-primary mb-3 shadow-sm">
                    <div class="card-header" style="background: linear-gradient(135deg,#37856f,#ff6b35);">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h5 class="mb-0 text-white">
                                    <i class="fas fa-briefcase"></i> {{ $program->title }}
                                    @if($program->subtitle)
                                        <small class="d-block" style="font-weight:400;font-size:.85rem;opacity:.9">{{ $program->subtitle }}</small>
                                    @endif
                                </h5>
                            </div>
                            <div class="col-md-4 text-right">
                                <span class="badge badge-{{ $program->status ? 'success' : 'danger' }}">
                                    {{ $program->status ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-2">
                                @if($program->banner_image && file_exists(public_path('assets/images/internship/'.$program->banner_image)))
                                    <img src="{{ asset('assets/images/internship/'.$program->banner_image) }}"
                                         alt="Banner" class="img-thumbnail" style="max-width:120px;">
                                @else
                                    <div class="text-muted small">No banner image</div>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Slug:</strong> <code>{{ $program->slug }}</code></p>
                                @if($program->features && count($program->features))
                                    <p class="mb-1"><strong>Features:</strong>
                                        {{ count($program->features) }} item(s)
                                    </p>
                                @endif
                                <p class="mb-1"><strong>Stats:</strong>
                                    Interns: {{ $program->interns_trained }} |
                                    Placement: {{ $program->placement_rate }} |
                                    Companies: {{ $program->partner_companies }} |
                                    Rating: {{ $program->avg_rating }}
                                </p>
                            </div>
                            <div class="col-md-4">
                                <div class="btn-group btn-group-sm w-100">
                                    <a href="{{ route('admin.internship-program.edit', $program->id) }}"
                                       class="btn btn-warning">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.internship-program.destroy', $program->id) }}"
                                          method="POST" style="display:inline;flex:1;"
                                          onsubmit="return confirm('Delete this program?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm w-100">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                                <div class="mt-2 d-flex gap-1 justify-content-end flex-wrap">
                                     <a href="{{ route('front.internship.list') }}" target="_blank"
                                        class="btn btn-info btn-sm">
                                         <i class="fas fa-list"></i> View List
                                     </a>
                                     <a href="{{ route('front.internship.detail', $program->slug) }}" target="_blank"
                                        class="btn btn-secondary btn-sm">
                                         <i class="fas fa-eye"></i> View Detail
                                     </a>
                                 </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="card">
                    <div class="card-body text-center py-5">
                        <p class="text-muted mb-3">No internship programs found.</p>
                        <a href="{{ route('admin.internship-program.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Create First Program
                        </a>
                    </div>
                </div>
            @endforelse

            @if($programs->hasPages())
                <div class="d-flex justify-content-center mt-3">
                    {{ $programs->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
