@extends('admin.layouts.master-layouts')

@section('title', 'PDF Property Editor')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">PDF Property Editor</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">PDF Editor</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Upload PDF and Edit Properties</h3>
                    </div>
                    <form action="{{ route('admin.pdf.process') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="card-body">
                            @if(session('error'))
                                <div class="alert alert-danger">{{ session('error') }}</div>
                            @endif

                            <div class="form-group">
                                <label for="pdf_file">Select PDF File</label>
                                <div class="input-group">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="pdf_file" name="pdf_file" accept=".pdf" required>
                                        <label class="custom-file-label" for="pdf_file">Choose file</label>
                                    </div>
                                </div>
                                @error('pdf_file')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="title">Document Title</label>
                                <input type="text" class="form-control" id="title" name="title" placeholder="Enter new title">
                            </div>

                            <div class="form-group">
                                <label for="author">Author</label>
                                <input type="text" class="form-control" id="author" name="author" placeholder="Enter new author">
                            </div>

                            <div class="form-group">
                                <label for="subject">Subject</label>
                                <input type="text" class="form-control" id="subject" name="subject" placeholder="Enter subject">
                            </div>

                            <div class="form-group">
                                <label for="keywords">Keywords</label>
                                <input type="text" class="form-control" id="keywords" name="keywords" placeholder="Enter keywords">
                            </div>

                            <hr>

                            <h5 class="mb-3">Advanced Options (Optional)</h5>

                            <div class="form-group">
                                <label for="creator">Creator</label>
                                <input type="text" class="form-control" id="creator" name="creator" placeholder="Defaults to Admin Panel PDF Tool">
                            </div>

                            <div class="form-group">
                                <label for="creation_date">Creation Date</label>
                                <input type="datetime-local" class="form-control" id="creation_date" name="creation_date">
                                <small class="form-text text-muted">If empty, the current time is used.</small>
                            </div>

                            <div class="form-group">
                                <label for="modification_date">Modification Date</label>
                                <input type="datetime-local" class="form-control" id="modification_date" name="modification_date">
                                <small class="form-text text-muted">If empty, the modification date is not forced.</small>
                            </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">Process and Download</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('script')
<script>
    // Custom file input label update
    $(".custom-file-input").on("change", function() {
        var fileName = $(this).val().split("\\").pop();
        $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
    });
</script>
@endsection
