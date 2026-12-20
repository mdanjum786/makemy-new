@extends('admin.layouts.master-layouts')

@section('title', 'Add Internship Program')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Add Internship Program</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.internship-program.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                </div>

                <form action="{{ route('admin.internship-program.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @include('admin.internship-program._form')
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Program
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('custom-scripts')
<script>
$(document).ready(function() {
    $('#description').summernote({ height: 200 });
});
</script>
@endpush
