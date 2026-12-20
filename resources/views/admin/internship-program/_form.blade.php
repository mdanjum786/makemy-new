<div class="card-body">
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ── Basic Info ──────────────────────────────────────── --}}
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label" for="title">Page Title <span class="text-danger">*</span></label>
                <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror"
                       value="{{ old('title', $program->title ?? '') }}" placeholder="e.g. Internship Program" required>
                @error('title') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label" for="slug">Slug</label>
                <input type="text" id="slug" name="slug" class="form-control @error('slug') is-invalid @enderror"
                       value="{{ old('slug', $program->slug ?? '') }}" placeholder="auto-generated if empty">
                @error('slug') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label" for="subtitle">Hero Subtitle</label>
        <input type="text" id="subtitle" name="subtitle" class="form-control @error('subtitle') is-invalid @enderror"
               value="{{ old('subtitle', $program->subtitle ?? '') }}"
               placeholder="e.g. Kickstart Your Career with Industry-Leading Internships">
        @error('subtitle') <span class="invalid-feedback">{{ $message }}</span> @enderror
    </div>

    {{-- ── Banner Image ────────────────────────────────────── --}}
    <div class="mb-3">
        <label class="form-label" for="banner_image">
            Banner / Hero Image <small class="text-muted">(Displayed as the hero section background)</small>
        </label>
        @if(!empty($program->banner_image ?? null) && file_exists(public_path('assets/images/internship/'.$program->banner_image)))
            <div class="mb-2">
                <img src="{{ asset('assets/images/internship/'.$program->banner_image) }}"
                     alt="Current banner" class="img-thumbnail" style="max-height:180px;">
                <p class="small text-muted mt-1">Current banner image</p>
            </div>
        @endif
        <input type="file" id="banner_image" name="banner_image"
               class="form-control @error('banner_image') is-invalid @enderror" accept="image/*">
        <small class="text-muted">Max 4MB. JPEG, PNG, JPG, GIF, WEBP. Leave empty to keep current.</small>
        @error('banner_image') <span class="invalid-feedback">{{ $message }}</span> @enderror
    </div>

    {{-- ── Description ─────────────────────────────────────── --}}
    <div class="mb-3">
        <label class="form-label" for="description">Page Description</label>
        <textarea id="description" name="description"
                  class="form-control @error('description') is-invalid @enderror"
                  rows="4">{{ old('description', $program->description ?? '') }}</textarea>
        @error('description') <span class="invalid-feedback">{{ $message }}</span> @enderror
    </div>

    {{-- ── Feature Cards ────────────────────────────────────── --}}
    <div class="mb-3">
        <label class="form-label" for="features">
            Feature Cards <small class="text-muted">(One per line: Icon | Title | Description — e.g. <code>fa fa-laptop-code | Hands-On Projects | Work on real-world projects</code>)</small>
        </label>
        <textarea id="features" name="features"
                  class="form-control @error('features') is-invalid @enderror" rows="6"
                  placeholder="fa fa-laptop-code | Hands-On Projects | Work on real-world projects that build your portfolio&#10;fa fa-users | Expert Mentorship | Learn from industry professionals&#10;fa fa-certificate | Certificate | Industry-recognized certificate on completion">{{ old('features', isset($program) ? implode("\n", array_map(fn($f) => $f, (array)($program->features ?? []))) : '') }}</textarea>
        @error('features') <span class="invalid-feedback">{{ $message }}</span> @enderror
    </div>

    {{-- ── Benefits ─────────────────────────────────────────── --}}
    <div class="mb-3">
        <label class="form-label" for="benefits">
            Benefits (Why Join Us) <small class="text-muted">(One per line: Icon | Title | Description)</small>
        </label>
        <textarea id="benefits" name="benefits"
                  class="form-control @error('benefits') is-invalid @enderror" rows="5"
                  placeholder="fa fa-rocket | Fast-Track Your Career | Gain practical experience that makes you job-ready&#10;fa fa-book | Learn Latest Technologies | Work with cutting-edge tools">{{ old('benefits', isset($program) ? implode("\n", (array)($program->benefits ?? [])) : '') }}</textarea>
        @error('benefits') <span class="invalid-feedback">{{ $message }}</span> @enderror
    </div>

    {{-- ── FAQs ─────────────────────────────────────────────── --}}
    <div class="mb-3">
        <label class="form-label" for="faqs">
            FAQs <small class="text-muted">(One per line: Question | Answer)</small>
        </label>
        <textarea id="faqs" name="faqs"
                  class="form-control @error('faqs') is-invalid @enderror" rows="6"
                  placeholder="What are the eligibility criteria? | Open to students and fresh graduates passionate about learning&#10;What is the duration? | 4 weeks to 6 months depending on program">{{ old('faqs', isset($program) && $program->faqs ? implode("\n", array_map(fn($f) => ($f['question'] ?? '').' | '.($f['answer'] ?? ''), (array)$program->faqs)) : '') }}</textarea>
        @error('faqs') <span class="invalid-feedback">{{ $message }}</span> @enderror
    </div>

    {{-- ── Internship Types ─────────────────────────────────── --}}
    <div class="mb-3">
        <label class="form-label" for="internship_types">
            Internship Types (Dropdown Options) <small class="text-muted">(One per line)</small>
        </label>
        <textarea id="internship_types" name="internship_types"
                  class="form-control @error('internship_types') is-invalid @enderror" rows="5"
                  placeholder="Web Development&#10;Mobile App Development&#10;UI/UX Design&#10;Digital Marketing&#10;Data Science">{{ old('internship_types', isset($program) ? implode("\n", (array)($program->internship_types ?? [])) : '') }}</textarea>
        @error('internship_types') <span class="invalid-feedback">{{ $message }}</span> @enderror
    </div>

    {{-- ── Enrolment Fee ───────────────────────────────────── --}}
    <hr><h5>Enrolment Fee</h5>
    <div class="row">
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Fee Amount (₹) <small class="text-muted">(0 = Free)</small></label>
                <input type="number" name="fee" class="form-control @error('fee') is-invalid @enderror"
                       min="0" step="0.01"
                       value="{{ old('fee', $program->fee ?? 0) }}" placeholder="0.00">
                @error('fee') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
        </div>
        <div class="col-md-8">
            <div class="mb-3">
                <label class="form-label">Fee Label <small class="text-muted">(e.g. "Enrolment Fee" or "Registration Fee")</small></label>
                <input type="text" name="fee_label" class="form-control"
                       value="{{ old('fee_label', $program->fee_label ?? 'Enrolment Fee') }}" placeholder="Enrolment Fee">
            </div>
        </div>
    </div>

    {{-- ── Stats ────────────────────────────────────────────── --}}
    <hr><h5>Stats / Numbers</h5>
    <div class="row">
        <div class="col-md-3">
            <div class="mb-3">
                <label class="form-label">Interns Trained</label>
                <input type="text" name="interns_trained" class="form-control"
                       value="{{ old('interns_trained', $program->interns_trained ?? '500+') }}" placeholder="500+">
            </div>
        </div>
        <div class="col-md-3">
            <div class="mb-3">
                <label class="form-label">Placement Rate</label>
                <input type="text" name="placement_rate" class="form-control"
                       value="{{ old('placement_rate', $program->placement_rate ?? '95%') }}" placeholder="95%">
            </div>
        </div>
        <div class="col-md-3">
            <div class="mb-3">
                <label class="form-label">Partner Companies</label>
                <input type="text" name="partner_companies" class="form-control"
                       value="{{ old('partner_companies', $program->partner_companies ?? '50+') }}" placeholder="50+">
            </div>
        </div>
        <div class="col-md-3">
            <div class="mb-3">
                <label class="form-label">Avg Rating</label>
                <input type="text" name="avg_rating" class="form-control"
                       value="{{ old('avg_rating', $program->avg_rating ?? '4.8') }}" placeholder="4.8">
            </div>
        </div>
    </div>

    {{-- ── Status & Sort ────────────────────────────────────── --}}
    <div class="row">
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Sort Order</label>
                <input type="number" name="sort_order" class="form-control" min="0"
                       value="{{ old('sort_order', $program->sort_order ?? 0) }}">
            </div>
        </div>
        <div class="col-md-8">
            <div class="form-check mt-4">
                <input type="checkbox" class="form-check-input" id="status" name="status"
                       value="1" {{ old('status', ($program->status ?? true)) ? 'checked' : '' }}>
                <label class="form-check-label" for="status">Active</label>
            </div>
        </div>
    </div>

    {{-- ── SEO ──────────────────────────────────────────────── --}}
    <hr><h5>SEO</h5>
    <div class="mb-3">
        <label class="form-label">Meta Title</label>
        <input type="text" name="meta_title" class="form-control" maxlength="255"
               value="{{ old('meta_title', $program->meta_title ?? '') }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Meta Keywords</label>
        <input type="text" name="meta_keywords" class="form-control" maxlength="255"
               value="{{ old('meta_keywords', $program->meta_keywords ?? '') }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Meta Description</label>
        <textarea name="meta_description" class="form-control" rows="3"
                  maxlength="500">{{ old('meta_description', $program->meta_description ?? '') }}</textarea>
    </div>
</div>
