@php $page = urlencode(url()->current()); $words = urlencode($name); @endphp
<div class="mt-5"><h2 class="h3">Share this page</h2><p class="share d-flex flex-wrap gap-2 mb-0">
    <a href="https://www.facebook.com/sharer/sharer.php?u={{ $page }}" target="_blank" rel="noopener">Facebook</a>
    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $page }}" target="_blank" rel="noopener">LinkedIn</a>
    <a href="https://twitter.com/intent/tweet?url={{ $page }}&text={{ $words }}" target="_blank" rel="noopener">X</a>
    <a href="https://wa.me/?text={{ $words }}%20{{ $page }}" target="_blank" rel="noopener">WhatsApp</a>
    <a href="mailto:?subject={{ rawurlencode($name) }}&body={{ $page }}">Email</a>
</p></div>
