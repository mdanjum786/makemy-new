@extends('front.layouts.account')
@section('title', 'My resume | MakeMyCareers')
@section('heading', 'My resume')
@section('intro', 'Our placement team uses this resume when they contact companies.')

@section('account')
@php $me = Auth::user(); $file = $me->resume_file ? asset('assets/resumes/'.rawurlencode($me->resume_file)) : null; @endphp
@if($file)
<div class="panel mb-4">
    <div class="d-flex flex-wrap align-items-center gap-3">
        <x-icon name="file-text" size="32" />
        <div class="flex-fill"><h2 class="h4 mb-0 text-break">{{ $me->resume_title ?: 'Current resume' }}</h2><span>Uploaded {{ $me->resume_updated_at ? \Carbon\Carbon::parse($me->resume_updated_at)->format('d M Y') : '' }}</span></div>
        <a class="btn btn-outline-brand" href="{{ $file }}" target="_blank" rel="noopener">Open</a>
        <form action="{{ route('front.delete-resume') }}" method="POST" data-ajax data-reload data-confirm="Delete your current resume?">@csrf<button class="btn btn-outline-danger" type="submit">Delete</button><p class="form-msg mb-0 mt-2" role="status"></p></form>
    </div>
</div>
@endif
<form class="panel" id="resumeUploadForm" action="{{ route('front.upload-resume') }}" method="POST" enctype="multipart/form-data" data-ajax data-reload novalidate>
    @csrf
    <h2 class="h4">{{ $file ? 'Replace your resume' : 'Upload your resume' }}</h2>
    <div class="mb-3">
        <label class="drop" for="resume_file"><x-icon name="upload" size="32" /><strong>Choose a file or drop it here</strong><span>PDF, DOC or DOCX, up to 5 MB</span></label>
        <input class="form-control mt-3" type="file" name="resume_file" id="resume_file" accept=".pdf,.doc,.docx" data-max-mb="5" required>
        <div class="invalid-feedback">Choose a PDF, DOC or DOCX file up to 5 MB.</div>
    </div>
    <div class="mb-3"><label class="form-label" for="resume_title">Title (optional)</label><input class="form-control" id="resume_title" name="resume_title" maxlength="190" value="{{ $me->resume_title }}"></div>
    <div class="mb-3"><label class="form-label" for="resume_notes">Notes for our team (optional)</label><textarea class="form-control" id="resume_notes" name="resume_notes" rows="3" maxlength="1000">{{ $me->resume_notes }}</textarea></div>
    <button class="btn btn-accent" type="submit">Upload resume</button>
    <p class="form-msg mb-0 mt-3" role="status"></p>
</form>
<div class="panel mt-4"><h2 class="h4">Tips for a good resume</h2>
    <ul class="checks">@foreach(['Keep it to one or two pages.', 'Put your skills and training near the top.', 'Use the same words as the job you want.', 'Save it as a PDF so it looks the same everywhere.'] as $tip)<li><x-icon name="check" /><span>{{ $tip }}</span></li>@endforeach</ul>
</div>
@endsection
@push('scripts')
<script>
const drop = document.querySelector('.drop'), input = document.getElementById('resume_file');
['dragover', 'dragleave', 'drop'].forEach(type => drop.addEventListener(type, event => {
    event.preventDefault();
    drop.classList.toggle('over', type === 'dragover');
    if (type === 'drop' && event.dataTransfer.files.length) {
        const one = new DataTransfer();
        one.items.add(event.dataTransfer.files[0]);
        input.files = one.files;
        input.dispatchEvent(new Event('change'));
    }
}));
</script>
@endpush
