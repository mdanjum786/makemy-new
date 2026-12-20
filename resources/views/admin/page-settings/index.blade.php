@extends('admin.layouts.master-layouts')

@section('title', 'Page Banner Settings')

@section('content')
<div class="container-fluid">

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

    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-image"></i> Page Banner Settings</h3>
            <div class="card-tools">
                <small class="text-white opacity-75">Set individual banner images for each page's hero/breadcrumb section</small>
            </div>
        </div>
        <div class="card-body p-0">

            @foreach($pages as $key => $label)
                @php $s = $settings->get($key); @endphp
                <div class="border-bottom p-4" id="section-{{ $key }}">
                    <div class="row align-items-center">

                        {{-- Left: label + current image --}}
                        <div class="col-lg-3 col-md-4 mb-3 mb-md-0">
                            <h6 class="font-weight-bold mb-1">
                                <i class="fas fa-file-alt text-primary mr-1"></i>
                                {{ $label }}
                            </h6>
                            <div class="mt-2">
                                @if($s && $s->banner_image && file_exists(public_path('assets/images/page-banners/'.$s->banner_image)))
                                    <img src="{{ asset('assets/images/page-banners/'.$s->banner_image) }}"
                                         alt="Banner" class="img-thumbnail"
                                         style="max-height:90px;max-width:160px;object-fit:cover;">
                                    <div class="mt-1">
                                        <form action="{{ route('admin.page-settings.remove-banner', $key) }}"
                                              method="POST" style="display:inline;"
                                              onsubmit="return confirm('Remove banner image for this page?')">
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-xs py-0 px-2">
                                                <i class="fas fa-times"></i> Remove
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="badge badge-secondary"><i class="fas fa-image mr-1"></i> No banner set</span>
                                @endif
                            </div>
                        </div>

                        {{-- Right: update form --}}
                        <div class="col-lg-9 col-md-8">
                            <form action="{{ route('admin.page-settings.update', $key) }}"
                                  method="POST" enctype="multipart/form-data">
                                @csrf @method('PUT')

                                <div class="row">
                                    <div class="col-md-5 mb-2">
                                        <label class="small font-weight-bold text-muted">Banner Image
                                            <small class="text-info">(Max 4MB · JPEG/PNG/WebP)</small>
                                        </label>
                                        <input type="file" name="banner_image"
                                               class="form-control form-control-sm" accept="image/*">
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <label class="small font-weight-bold text-muted">Title Override <small>(optional)</small></label>
                                        <input type="text" name="banner_title"
                                               class="form-control form-control-sm"
                                               placeholder="Leave blank to use default"
                                               value="{{ $s->banner_title ?? '' }}">
                                    </div>
                                    <div class="col-md-3 mb-2 d-flex align-items-end">
                                        <button type="submit" class="btn btn-primary btn-sm w-100">
                                            <i class="fas fa-save"></i> Save
                                        </button>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-9 mb-1">
                                        <label class="small font-weight-bold text-muted">Subtitle Override <small>(optional)</small></label>
                                        <input type="text" name="banner_subtitle"
                                               class="form-control form-control-sm"
                                               placeholder="Leave blank to use default"
                                               value="{{ $s->banner_subtitle ?? '' }}">
                                    </div>
                                </div>

                            </form>
                        </div>

                    </div>
                </div>
            @endforeach

        </div>{{-- card-body --}}
    </div>{{-- card --}}
</div>
@endsection
