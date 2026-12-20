@extends('admin.layouts.master-layouts')
@section('title', 'Testimonial Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Testimonial Details: {{ $testimonial->name }}</h3>
                    <a href="{{ route('admin.testimonials.index') }}" class="btn btn-secondary float-right">
                        <i class="fas fa-arrow-left"></i> Back to Testimonials
                    </a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="text-center">
                                @if($testimonial->image)
                                    <img src="{{ asset('assets/images/testimonials/' . $testimonial->image) }}" 
                                         alt="{{ $testimonial->name }}" 
                                         class="img-fluid" 
                                         style="max-width: 200px; max-height: 200px; object-fit: cover; border-radius: 50%;">
                                @else
                                    <div class="bg-light p-5 text-muted" style="border-radius: 50%; width: 200px; height: 200px; margin: 0 auto; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-user fa-3x"></i>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-8">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="30%">ID:</th>
                                    <td>{{ $testimonial->id }}</td>
                                </tr>
                                <tr>
                                    <th>Name:</th>
                                    <td>{{ $testimonial->name }}</td>
                                </tr>
                                <tr>
                                    <th>Designation:</th>
                                    <td>{{ $testimonial->designation ?: 'Not specified' }}</td>
                                </tr>
                                <tr>
                                    <th>Company:</th>
                                    <td>{{ $testimonial->company ?: 'Not specified' }}</td>
                                </tr>
                                <tr>
                                    <th>Rating:</th>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star {{ $i <= $testimonial->rating ? 'text-warning' : 'text-muted' }}"></i>
                                            @endfor
                                            <span class="ml-2">({{ $testimonial->rating }}/5)</span>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Testimonial:</th>
                                    <td>
                                        <div class="border p-3 rounded bg-light">
                                            <em>"{{ $testimonial->testimonial }}"</em>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Sort Order:</th>
                                    <td>{{ $testimonial->sort_order }}</td>
                                </tr>
                                <tr>
                                    <th>Status:</th>
                                    <td>
                                        <span class="badge badge-{{ $testimonial->status ? 'success' : 'danger' }}">
                                            {{ $testimonial->status ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Created:</th>
                                    <td>{{ $testimonial->created_at->format('M d, Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Updated:</th>
                                    <td>{{ $testimonial->updated_at->format('M d, Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit Testimonial
                        </a>
                        <a href="{{ route('admin.testimonials.index') }}" class="btn btn-secondary">
                            <i class="fas fa-list"></i> All Testimonials
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
