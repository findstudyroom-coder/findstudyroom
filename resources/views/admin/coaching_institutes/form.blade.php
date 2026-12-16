@extends('admin.master')

@section('content')
@php
    $isEdit = $institute->exists;
    $actionUrl = $isEdit ? route('coaching-institutes.update', $institute->id) : route('coaching-institutes.store');
    $quickMetrics = old('quick_metrics', $institute->quick_metrics ?? []);
    $aboutCards = old('about_cards', $institute->about_cards ?? []);
    $courses = old('courses', $institute->courses ?? []);
    $faculty = old('faculty', $institute->faculty ?? []);
    $featuredFacilities = old('featured_facilities', $institute->featured_facilities ?? []);
    $facilityTags = old('facility_tags', $institute->facility_tags ?? []);
    $gallery = old('gallery', $institute->gallery ?? []);
    $resultStats = old('result_stats', $institute->result_stats ?? []);
    $toppers = old('toppers', $institute->toppers ?? []);
    $breakdown = old('breakdown', $institute->rating_breakdown ?? ['5' => 78, '4' => 16, '3' => 4, '2' => 1, '1' => 1]);
    $enquiryCfg = $institute->enquiry_config;
    $customFields = old('enquiry_settings.custom_fields', $enquiryCfg['custom_fields'] ?? []);
    $learningModesText = old('enquiry_settings.learning_modes_text', implode(', ', $enquiryCfg['learning_modes'] ?? ['Offline', 'Online', 'Hybrid']));
@endphp

<div class="container-fluid py-4" data-bs-theme="dark" style="max-width: 1120px;">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-white mb-1">
                <i class="fas fa-university text-info me-2"></i>
                {{ $isEdit ? 'Edit Coaching Institute: ' . $institute->name : 'Add New Coaching Institute' }}
            </h4>
            <p class="small mb-0" style="color: #94a3b8;">Separated dynamic Coaching Institute template manager (courses, faculty, facilities, gallery, results, contact &amp; SEO).</p>
        </div>
        <div class="d-flex gap-2">
            @if($isEdit)
                <a href="{{ route('coaching-institute.show', $institute->slug) }}" target="_blank" class="btn btn-outline-info btn-sm">
                    <i class="fas fa-external-link-alt me-1"></i> Preview Live Page
                </a>
            @endif
            <a href="{{ route('coaching-institutes.index') }}" class="btn btn-outline-light btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger border-0 rounded-3 bg-danger text-white mb-4">
            <ul class="mb-0 small">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ $actionUrl }}" enctype="multipart/form-data">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <!-- 1. Identity & Hero -->
        <div class="card bg-dark border-secondary mb-4 p-4">
            <h6 class="text-warning text-uppercase fw-bold small mb-3"><i class="fas fa-id-card me-1"></i> 1. Institute Identity &amp; Hero</h6>
            <div class="row g-3">
                <div class="col-md-5">
                    <label class="form-label small text-white">Institute Name *</label>
                    <input type="text" name="name" required value="{{ old('name', $institute->name) }}" class="form-control bg-dark border-secondary text-white" placeholder="e.g. Sankalp Competitive Academy">
                </div>
                <div class="col-md-4">
                    <label class="form-label small text-white">Slug (URL Path)</label>
                    <input type="text" name="slug" value="{{ old('slug', $institute->slug) }}" class="form-control bg-dark border-secondary text-white font-monospace" placeholder="Auto-generated if left blank">
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-white">Established Year</label>
                    <input type="text" name="established_year" value="{{ old('established_year', $institute->established_year) }}" class="form-control bg-dark border-secondary text-white" placeholder="e.g. 2014">
                </div>
                <div class="col-12">
                    <label class="form-label small text-white">Tagline / Hero Description</label>
                    <textarea name="tagline" rows="2" class="form-control bg-dark border-secondary text-white" placeholder="Leading coaching institute in...">{{ old('tagline', $institute->tagline) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label small text-white">Exam Tags (Comma-separated)</label>
                    <input type="text" name="exam_tags_text" value="{{ old('exam_tags_text', implode(', ', $institute->exam_tags ?? [])) }}" class="form-control bg-dark border-secondary text-white" placeholder="UPSC & RPSC, SSC CGL & CHSL, Banking, NEET & JEE">
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-white">Rating (0–5)</label>
                    <input type="number" step="0.1" min="0" max="5" name="rating" value="{{ old('rating', $institute->rating) }}" class="form-control bg-dark border-secondary text-white">
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-white">Total Review Count</label>
                    <input type="number" min="0" name="review_count" value="{{ old('review_count', $institute->review_count) }}" class="form-control bg-dark border-secondary text-white">
                </div>
                <div class="col-md-6">
                    <label class="form-label small text-white">Cover Banner Image</label>
                    <div class="d-flex align-items-center gap-3 p-2.5 rounded-3 border border-secondary bg-black bg-opacity-25">
                        <img id="preview-cover" src="{{ $institute->cover_image_url }}" alt="Cover Preview" class="rounded-2 border border-secondary flex-shrink-0" style="width: 96px; height: 58px; object-fit: cover;">
                        <div class="flex-grow-1">
                            <input type="file" name="cover_file" class="form-control form-control-sm bg-dark border-secondary text-white mb-1" accept="image/*" onchange="previewSingleFile(this, 'preview-cover')">
                            <input type="text" name="cover_image" value="{{ old('cover_image', $institute->cover_image) }}" class="form-control form-control-sm bg-dark border-secondary text-secondary font-monospace" placeholder="Or external image URL" oninput="previewSingleUrl(this, 'preview-cover')">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label small text-white">Institute Logo</label>
                    <div class="d-flex align-items-center gap-3 p-2.5 rounded-3 border border-secondary bg-black bg-opacity-25">
                        <img id="preview-logo" src="{{ $institute->logo_url }}" alt="Logo Preview" class="rounded-2 border border-secondary flex-shrink-0" style="width: 58px; height: 58px; object-fit: cover;">
                        <div class="flex-grow-1">
                            <input type="file" name="logo_file" class="form-control form-control-sm bg-dark border-secondary text-white mb-1" accept="image/*" onchange="previewSingleFile(this, 'preview-logo')">
                            <input type="text" name="logo" value="{{ old('logo', $institute->logo) }}" class="form-control form-control-sm bg-dark border-secondary text-secondary font-monospace" placeholder="Or external logo URL" oninput="previewSingleUrl(this, 'preview-logo')">
                        </div>
                    </div>
                </div>
                <div class="col-md-4 d-flex align-items-center gap-4 pt-2">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="status" id="swStatus" value="1" {{ old('status', $institute->status) ? 'checked' : '' }}>
                        <label class="form-check-label text-white small fw-bold" for="swStatus">Active Publicly</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_verified" id="swVerified" value="1" {{ old('is_verified', $institute->is_verified) ? 'checked' : '' }}>
                        <label class="form-check-label text-info small fw-bold" for="swVerified">Verified Badge</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_featured" id="swFeatured" value="1" {{ old('is_featured', $institute->is_featured) ? 'checked' : '' }}>
                        <label class="form-check-label text-warning small fw-bold" for="swFeatured">Default (/coaching-institue)</label>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Quick Metrics & About -->
        <div class="card bg-dark border-secondary mb-4 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="text-warning text-uppercase fw-bold small mb-0"><i class="fas fa-th-large me-1"></i> 2. Quick Metric Cards &amp; About Section</h6>
                <button type="button" class="btn btn-outline-info btn-sm" onclick="addQuickMetricRow()">+ Add Metric Card</button>
            </div>
            <div id="quick-metrics-wrap" class="space-y-2 mb-4">
                @foreach($quickMetrics as $i => $m)
                <div class="row g-2 mb-2 align-items-center repeater-row">
                    <div class="col-md-3"><input type="text" name="quick_metrics[{{ $i }}][icon]" value="{{ $m['icon'] ?? 'school' }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Material icon (e.g. school)"></div>
                    <div class="col-md-4"><input type="text" name="quick_metrics[{{ $i }}][label]" value="{{ $m['label'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Label"></div>
                    <div class="col-md-3"><input type="text" name="quick_metrics[{{ $i }}][value]" value="{{ $m['value'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Value"></div>
                    <div class="col-md-1">
                        <select name="quick_metrics[{{ $i }}][color]" class="form-select form-select-sm bg-dark border-secondary text-white">
                            @foreach(['primary', 'secondary', 'accent'] as $c)<option value="{{ $c }}" {{ ($m['color'] ?? 'primary') === $c ? 'selected' : '' }}>{{ $c }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-md-1 text-end"><button type="button" class="btn btn-outline-danger btn-sm" onclick="removeRow(this)">×</button></div>
                </div>
                @endforeach
            </div>

            <div class="row g-3 pt-3 border-top border-secondary">
                <div class="col-md-6">
                    <label class="form-label small text-white">About Section Heading</label>
                    <input type="text" name="about_heading" value="{{ old('about_heading', $institute->about_heading) }}" class="form-control bg-dark border-secondary text-white">
                </div>
                <div class="col-md-6">
                    <label class="form-label small text-white">Core Specialization (Read More Expanded Text)</label>
                    <input type="text" name="about_specialization" value="{{ old('about_specialization', $institute->about_specialization) }}" class="form-control bg-dark border-secondary text-white">
                </div>
                <div class="col-12">
                    <label class="form-label small text-white">About Introduction</label>
                    <textarea name="about_intro" rows="2" class="form-control bg-dark border-secondary text-white">{{ old('about_intro', $institute->about_intro) }}</textarea>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4 mb-2">
                <span class="small fw-bold text-info">About Highlight Cards (Methodology / Why Choose Us)</span>
                <button type="button" class="btn btn-outline-info btn-sm" onclick="addAboutCardRow()">+ Add Highlight Card</button>
            </div>
            <div id="about-cards-wrap">
                @foreach($aboutCards as $i => $ac)
                <div class="row g-2 mb-2 align-items-center repeater-row">
                    <div class="col-md-2"><input type="text" name="about_cards[{{ $i }}][icon]" value="{{ $ac['icon'] ?? 'psychology' }}" class="form-control form-control-sm bg-dark border-secondary text-white"></div>
                    <div class="col-md-3"><input type="text" name="about_cards[{{ $i }}][title]" value="{{ $ac['title'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Title"></div>
                    <div class="col-md-6"><input type="text" name="about_cards[{{ $i }}][description]" value="{{ $ac['description'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Description"></div>
                    <div class="col-md-1 text-end"><button type="button" class="btn btn-outline-danger btn-sm" onclick="removeRow(this)">×</button></div>
                </div>
                @endforeach
            </div>
        </div>

        @php
            $sectionMetaValues = old('section_meta', is_array($institute->section_meta) ? $institute->section_meta : []);
            $sectionMetaFields = [
                'courses' => ['Courses & Programs', 'Compare batch durations, learning modes, and transparent fee structures.'],
                'faculty' => ['Faculty & Mentors', 'Learn from full-time subject specialists with proven exam mentorship.'],
                'facilities' => ['Infrastructure & Facilities', 'Designed for focused, distraction-free study from morning to evening.'],
                'gallery' => ['Photos & Videos Gallery', 'Campus tour, classrooms, reading room, and highlights.'],
                'results' => ['Results & Achievements', 'Verified selections and exam merit highlights.'],
                'reviews' => ['Student Reviews & Ratings', 'Feedback from verified enrolled students.'],
                'location' => ['Location & Contact Information', 'Visit the campus, verify timings, or contact admissions.'],
            ];
        @endphp
        <!-- 2B. Dynamic Section Headings & Subtitles -->
        <div class="card bg-dark border-secondary mb-4 p-4">
            <h6 class="text-warning text-uppercase fw-bold small mb-2"><i class="fas fa-heading me-1"></i> Section Headings &amp; Subtitles (Optional Overrides)</h6>
            <p class="text-muted small mb-3">Leave blank to use default titles automatically tailored to each institute section.</p>
            <div class="row g-2">
                @foreach($sectionMetaFields as $secKey => [$defHeading, $defSubtitle])
                <div class="col-md-6">
                    <div class="p-2 rounded border border-secondary bg-black bg-opacity-25">
                        <div class="small text-info fw-semibold mb-1">{{ ucfirst($secKey) }} Section</div>
                        <input type="text" name="section_meta[{{ $secKey }}][heading]" value="{{ $sectionMetaValues[$secKey]['heading'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-white mb-1" placeholder="{{ $defHeading }}">
                        <input type="text" name="section_meta[{{ $secKey }}][subtitle]" value="{{ $sectionMetaValues[$secKey]['subtitle'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="{{ $defSubtitle }}">
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- 3. Courses & Programs -->
        <div class="card bg-dark border-secondary mb-4 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="text-warning text-uppercase fw-bold small mb-0"><i class="fas fa-book-open me-1"></i> 3. Courses &amp; Fee Programs</h6>
                <button type="button" class="btn btn-outline-info btn-sm" onclick="addCourseRow()">+ Add Course</button>
            </div>
            <div id="courses-wrap">
                @foreach($courses as $i => $c)
                <div class="p-3 rounded-3 border border-secondary mb-3 repeater-row">
                    <div class="row g-2">
                        <div class="col-md-4"><input type="text" name="courses[{{ $i }}][title]" value="{{ $c['title'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Course Title"></div>
                        <div class="col-md-3"><input type="text" name="courses[{{ $i }}][category_label]" value="{{ $c['category_label'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Category (e.g. UPSC / RPSC)"></div>
                        <div class="col-md-2"><input type="text" name="courses[{{ $i }}][category]" value="{{ $c['category'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Filter key (upsc)"></div>
                        <div class="col-md-2"><input type="text" name="courses[{{ $i }}][fee_label]" value="{{ $c['fee_label'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Fee (₹48,000)"></div>
                        <div class="col-md-1 text-end"><button type="button" class="btn btn-outline-danger btn-sm" onclick="removeRow(this)">×</button></div>
                        <div class="col-md-3"><input type="text" name="courses[{{ $i }}][duration]" value="{{ $c['duration'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Duration (12 Months)"></div>
                        <div class="col-md-3"><input type="text" name="courses[{{ $i }}][mode]" value="{{ $c['mode'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Mode (Offline & Hybrid)"></div>
                        <div class="col-md-3"><input type="text" name="courses[{{ $i }}][badge_text]" value="{{ $c['badge_text'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Badge (Seats Open)"></div>
                        <div class="col-md-3">
                            <select name="courses[{{ $i }}][badge_variant]" class="form-select form-select-sm bg-dark border-secondary text-white">
                                <option value="success" {{ ($c['badge_variant'] ?? 'success') === 'success' ? 'selected' : '' }}>Green Badge</option>
                                <option value="accent" {{ ($c['badge_variant'] ?? '') === 'accent' ? 'selected' : '' }}>Amber Badge</option>
                            </select>
                        </div>
                        <div class="col-12"><input type="text" name="courses[{{ $i }}][details]" value="{{ $c['details'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Course syllabus & batch details shown in popup modal"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- 4. Faculty & Mentors -->
        <div class="card bg-dark border-secondary mb-4 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="text-warning text-uppercase fw-bold small mb-0"><i class="fas fa-chalkboard-teacher me-1"></i> 4. Faculty &amp; Mentors</h6>
                <button type="button" class="btn btn-outline-info btn-sm" onclick="addFacultyRow()">+ Add Faculty</button>
            </div>
            <div id="faculty-wrap">
                @foreach($faculty as $i => $f)
                <div class="p-3 rounded-3 border border-secondary mb-3 repeater-row">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-3"><input type="text" name="faculty[{{ $i }}][name]" value="{{ $f['name'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Name"></div>
                        <div class="col-md-3"><input type="text" name="faculty[{{ $i }}][role]" value="{{ $f['role'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Subject / Role"></div>
                        <div class="col-md-2"><input type="text" name="faculty[{{ $i }}][experience]" value="{{ $f['experience'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="14+ Years"></div>
                        <div class="col-md-3"><input type="text" name="faculty[{{ $i }}][qualification]" value="{{ $f['qualification'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Qualification"></div>
                        <div class="col-md-1 text-end"><button type="button" class="btn btn-outline-danger btn-sm" onclick="removeRow(this)">×</button></div>
                        <div class="col-md-5"><input type="text" name="faculty[{{ $i }}][bio]" value="{{ $f['bio'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Short bio"></div>
                        <div class="col-md-1 text-center"><img src="{{ \App\Models\CoachingInstitute::resolveMediaUrl($f['photo'] ?? null) }}" class="row-img-preview rounded-circle border border-secondary" style="width: 36px; height: 36px; object-fit: cover;" alt="Faculty"></div>
                        <div class="col-md-3"><input type="text" name="faculty[{{ $i }}][photo]" value="{{ $f['photo'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-secondary" placeholder="Photo URL" oninput="previewRowUrl(this)"></div>
                        <div class="col-md-3"><input type="file" name="faculty_files[{{ $i }}]" class="form-control form-control-sm bg-dark border-secondary text-white" accept="image/*" onchange="previewRowFile(this)"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- 5. Facilities & Gallery -->
        <div class="card bg-dark border-secondary mb-4 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="text-warning text-uppercase fw-bold small mb-0"><i class="fas fa-building me-1"></i> 5. Infrastructure, Facilities &amp; Gallery</h6>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-info btn-sm" onclick="addFeaturedFacilityRow()">+ Add Featured Facility</button>
                    <button type="button" class="btn btn-outline-info btn-sm" onclick="addFacilityTagRow()">+ Add Amenity Tag</button>
                    <button type="button" class="btn btn-outline-info btn-sm" onclick="addGalleryRow()">+ Add Gallery Photo</button>
                </div>
            </div>

            <div class="small fw-bold text-info mb-2">Featured Facility Cards</div>
            <div id="featured-facilities-wrap" class="mb-3">
                @foreach($featuredFacilities as $i => $ff)
                <div class="row g-2 mb-2 align-items-center repeater-row">
                    <div class="col-md-1 text-center"><img src="{{ \App\Models\CoachingInstitute::resolveMediaUrl($ff['image'] ?? null) }}" class="row-img-preview rounded-2 border border-secondary" style="width: 48px; height: 34px; object-fit: cover;" alt="Facility"></div>
                    <div class="col-md-2"><input type="text" name="featured_facilities[{{ $i }}][icon]" value="{{ $ff['icon'] ?? 'cast_for_education' }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Icon"></div>
                    <div class="col-md-2"><input type="text" name="featured_facilities[{{ $i }}][title]" value="{{ $ff['title'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Title"></div>
                    <div class="col-md-2"><input type="text" name="featured_facilities[{{ $i }}][subtitle]" value="{{ $ff['subtitle'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Subtitle"></div>
                    <div class="col-md-2"><input type="text" name="featured_facilities[{{ $i }}][image]" value="{{ $ff['image'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-secondary" placeholder="Image URL" oninput="previewRowUrl(this)"></div>
                    <div class="col-md-2"><input type="file" name="facility_files[{{ $i }}]" class="form-control form-control-sm bg-dark border-secondary text-white" accept="image/*" onchange="previewRowFile(this)"></div>
                    <div class="col-md-1 text-end"><button type="button" class="btn btn-outline-danger btn-sm" onclick="removeRow(this)">×</button></div>
                </div>
                @endforeach
            </div>

            <div class="small fw-bold text-info mb-2">Amenity Tags</div>
            <div id="facility-tags-wrap" class="mb-3">
                @foreach($facilityTags as $i => $ft)
                <div class="row g-2 mb-2 align-items-center repeater-row">
                    <div class="col-md-4"><input type="text" name="facility_tags[{{ $i }}][icon]" value="{{ $ft['icon'] ?? 'check_circle' }}" class="form-control form-control-sm bg-dark border-secondary text-white"></div>
                    <div class="col-md-7"><input type="text" name="facility_tags[{{ $i }}][label]" value="{{ $ft['label'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Amenity Label"></div>
                    <div class="col-md-1 text-end"><button type="button" class="btn btn-outline-danger btn-sm" onclick="removeRow(this)">×</button></div>
                </div>
                @endforeach
            </div>

            <div class="small fw-bold text-info mb-2">Gallery Photos &amp; Campus Video</div>
            <div id="gallery-wrap">
                @foreach($gallery as $i => $g)
                <div class="row g-2 mb-2 align-items-center repeater-row">
                    <div class="col-md-1 text-center"><img src="{{ \App\Models\CoachingInstitute::resolveMediaUrl($g['image'] ?? null) }}" class="row-img-preview rounded-2 border border-secondary" style="width: 48px; height: 34px; object-fit: cover;" alt="Gallery"></div>
                    <div class="col-md-2"><input type="text" name="gallery[{{ $i }}][title]" value="{{ $g['title'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Caption"></div>
                    <div class="col-md-3"><input type="text" name="gallery[{{ $i }}][image]" value="{{ $g['image'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-secondary" placeholder="Image URL" oninput="previewRowUrl(this)"></div>
                    <div class="col-md-2"><input type="file" name="gallery_files[{{ $i }}]" class="form-control form-control-sm bg-dark border-secondary text-white" accept="image/*" onchange="previewRowFile(this)"></div>
                    <div class="col-md-2"><input type="text" name="gallery[{{ $i }}][video_url]" value="{{ $g['video_url'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Optional video URL"></div>
                    <div class="col-md-1">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="gallery[{{ $i }}][is_video]" value="1" {{ !empty($g['is_video']) ? 'checked' : '' }}>
                            <label class="form-check-label small text-white">Video</label>
                        </div>
                    </div>
                    <div class="col-md-1 text-end"><button type="button" class="btn btn-outline-danger btn-sm" onclick="removeRow(this)">×</button></div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- 6. Results, Toppers & Rating Distribution -->
        <div class="card bg-dark border-secondary mb-4 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="text-warning text-uppercase fw-bold small mb-0"><i class="fas fa-trophy me-1"></i> 6. Results, Toppers &amp; Rating Breakdown</h6>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-info btn-sm" onclick="addResultStatRow()">+ Add Result Stat</button>
                    <button type="button" class="btn btn-outline-info btn-sm" onclick="addTopperRow()">+ Add Topper</button>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label small text-white">Results Subtitle</label>
                <input type="text" name="results_subtitle" value="{{ old('results_subtitle', $institute->results_subtitle) }}" class="form-control bg-dark border-secondary text-white">
            </div>
            <div id="result-stats-wrap" class="mb-3">
                @foreach($resultStats as $i => $rs)
                <div class="row g-2 mb-2 align-items-center repeater-row">
                    <div class="col-md-3"><input type="text" name="result_stats[{{ $i }}][value]" value="{{ $rs['value'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="142+"></div>
                    <div class="col-md-6"><input type="text" name="result_stats[{{ $i }}][label]" value="{{ $rs['label'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Final Selections"></div>
                    <div class="col-md-2">
                        <select name="result_stats[{{ $i }}][color]" class="form-select form-select-sm bg-dark border-secondary text-white">
                            @foreach(['primary', 'secondary', 'accent'] as $c)<option value="{{ $c }}" {{ ($rs['color'] ?? 'primary') === $c ? 'selected' : '' }}>{{ $c }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-md-1 text-end"><button type="button" class="btn btn-outline-danger btn-sm" onclick="removeRow(this)">×</button></div>
                </div>
                @endforeach
            </div>
            <div id="toppers-wrap" class="mb-3">
                @foreach($toppers as $i => $tp)
                <div class="row g-2 mb-2 align-items-center repeater-row">
                    <div class="col-md-1 text-center"><img src="{{ \App\Models\CoachingInstitute::resolveMediaUrl($tp['photo'] ?? null) }}" class="row-img-preview rounded-circle border border-secondary" style="width: 36px; height: 36px; object-fit: cover;" alt="Topper"></div>
                    <div class="col-md-2"><input type="text" name="toppers[{{ $i }}][name]" value="{{ $tp['name'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Name"></div>
                    <div class="col-md-2"><input type="text" name="toppers[{{ $i }}][rank_badge]" value="{{ $tp['rank_badge'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Rank 42 • RAS"></div>
                    <div class="col-md-2"><input type="text" name="toppers[{{ $i }}][quote]" value="{{ $tp['quote'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Quote"></div>
                    <div class="col-md-2"><input type="text" name="toppers[{{ $i }}][photo]" value="{{ $tp['photo'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-secondary" placeholder="Photo URL" oninput="previewRowUrl(this)"></div>
                    <div class="col-md-2"><input type="file" name="topper_files[{{ $i }}]" class="form-control form-control-sm bg-dark border-secondary text-white" accept="image/*" onchange="previewRowFile(this)"></div>
                    <div class="col-md-1 text-end"><button type="button" class="btn btn-outline-danger btn-sm" onclick="removeRow(this)">×</button></div>
                </div>
                @endforeach
            </div>

            <div class="row g-2 pt-3 border-top border-secondary">
                <div class="col-12 small fw-bold text-info">Star Rating Breakdown (%)</div>
                @foreach([5, 4, 3, 2, 1] as $star)
                <div class="col">
                    <label class="form-label small text-white">{{ $star }} ★ (%)</label>
                    <input type="number" min="0" max="100" name="breakdown[{{ $star }}]" value="{{ $breakdown[(string)$star] ?? 0 }}" class="form-control form-control-sm bg-dark border-secondary text-white">
                </div>
                @endforeach
            </div>
        </div>

        <!-- 7. Dynamic Counselling / Enquiry Form & Image -->
        <div class="card bg-dark border-secondary mb-4 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="text-warning text-uppercase fw-bold small mb-0"><i class="fas fa-comments me-1"></i> 7. Counselling / Enquiry Sidebar Form &amp; Image</h6>
                <button type="button" class="btn btn-outline-info btn-sm" onclick="addCustomFieldRow()">+ Add Custom Field</button>
            </div>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small text-white">Top Pill Badge</label>
                    <input type="text" name="enquiry_settings[badge_text]" value="{{ old('enquiry_settings.badge_text', $enquiryCfg['badge_text']) }}" class="form-control bg-dark border-secondary text-white">
                </div>
                <div class="col-md-4">
                    <label class="form-label small text-white">Form Heading</label>
                    <input type="text" name="enquiry_settings[heading]" value="{{ old('enquiry_settings.heading', $enquiryCfg['heading']) }}" class="form-control bg-dark border-secondary text-white">
                </div>
                <div class="col-md-4">
                    <label class="form-label small text-white">Submit Button Label</label>
                    <input type="text" name="enquiry_settings[button_text]" value="{{ old('enquiry_settings.button_text', $enquiryCfg['button_text']) }}" class="form-control bg-dark border-secondary text-white">
                </div>
                <div class="col-md-6">
                    <label class="form-label small text-white">Form Subtitle</label>
                    <input type="text" name="enquiry_settings[subtitle]" value="{{ old('enquiry_settings.subtitle', $enquiryCfg['subtitle']) }}" class="form-control bg-dark border-secondary text-white">
                </div>
                <div class="col-md-6">
                    <label class="form-label small text-white">Thank You / Success Message</label>
                    <input type="text" name="enquiry_settings[success_message]" value="{{ old('enquiry_settings.success_message', $enquiryCfg['success_message']) }}" class="form-control bg-dark border-secondary text-white">
                </div>
                <div class="col-md-6">
                    <label class="form-label small text-white">Counselling Form Header Image (Optional)</label>
                    <div class="d-flex align-items-center gap-3 p-2.5 rounded-3 border border-secondary bg-black bg-opacity-25">
                        <img id="preview-enquiry-img" src="{{ $institute->enquiry_image_url ?: 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=600&auto=format&fit=crop' }}" alt="Counselling Image Preview" class="rounded-2 border border-secondary flex-shrink-0" style="width: 84px; height: 52px; object-fit: cover;">
                        <div class="flex-grow-1">
                            <input type="file" name="enquiry_image_file" class="form-control form-control-sm bg-dark border-secondary text-white mb-1" accept="image/*" onchange="previewSingleFile(this, 'preview-enquiry-img')">
                            <input type="text" name="enquiry_settings[image]" value="{{ old('enquiry_settings.image', $enquiryCfg['image'] ?? '') }}" class="form-control form-control-sm bg-dark border-secondary text-secondary font-monospace" placeholder="Leave blank to hide header image or paste URL" oninput="previewSingleUrl(this, 'preview-enquiry-img')">
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label small text-white">Learning Modes (Comma-separated)</label>
                    <input type="text" name="enquiry_settings[learning_modes_text]" value="{{ $learningModesText }}" class="form-control bg-dark border-secondary text-white" placeholder="Offline, Online, Hybrid">
                </div>
                <div class="col-md-2 d-flex align-items-center pt-4">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="enquiry_settings[show_message]" id="swShowMsg" value="1" {{ old('enquiry_settings.show_message', $enquiryCfg['show_message']) ? 'checked' : '' }}>
                        <label class="form-check-label text-white small" for="swShowMsg">Message Box</label>
                    </div>
                </div>
            </div>

            <div class="small fw-bold text-info mt-4 mb-2">Custom Extra Form Fields (Optional)</div>
            <div id="custom-fields-wrap">
                @foreach($customFields as $i => $cf)
                <div class="row g-2 mb-2 align-items-center repeater-row">
                    <div class="col-md-3"><input type="text" name="enquiry_settings[custom_fields][{{ $i }}][label]" value="{{ $cf['label'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Field Label (e.g. Target Year)"></div>
                    <div class="col-md-2">
                        <select name="enquiry_settings[custom_fields][{{ $i }}][type]" class="form-select form-select-sm bg-dark border-secondary text-white">
                            @foreach(['text', 'number', 'email', 'select'] as $tOpt)
                                <option value="{{ $tOpt }}" {{ ($cf['type'] ?? 'text') === $tOpt ? 'selected' : '' }}>{{ ucfirst($tOpt) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3"><input type="text" name="enquiry_settings[custom_fields][{{ $i }}][placeholder]" value="{{ $cf['placeholder'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Placeholder"></div>
                    <div class="col-md-2"><input type="text" name="enquiry_settings[custom_fields][{{ $i }}][options]" value="{{ $cf['options'] ?? '' }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Select options (comma)"></div>
                    <div class="col-md-1">
                        <div class="form-check"><input class="form-check-input" type="checkbox" name="enquiry_settings[custom_fields][{{ $i }}][required]" value="1" {{ !empty($cf['required']) ? 'checked' : '' }}><label class="form-check-label small text-white">Req</label></div>
                    </div>
                    <div class="col-md-1 text-end"><button type="button" class="btn btn-outline-danger btn-sm" onclick="removeRow(this)">×</button></div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- 8. Location, Contact, Schedule Window & SEO -->
        <div class="card bg-dark border-secondary mb-4 p-4">
            <h6 class="text-warning text-uppercase fw-bold small mb-3"><i class="fas fa-map-marker-alt me-1"></i> 8. Location, Contact, Schedule &amp; SEO</h6>
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label small text-white">City</label><input type="text" name="city" value="{{ old('city', $institute->city) }}" class="form-control bg-dark border-secondary text-white"></div>
                <div class="col-md-4"><label class="form-label small text-white">State</label><input type="text" name="state" value="{{ old('state', $institute->state) }}" class="form-control bg-dark border-secondary text-white"></div>
                <div class="col-md-4"><label class="form-label small text-white">Pincode</label><input type="text" name="pincode" value="{{ old('pincode', $institute->pincode) }}" class="form-control bg-dark border-secondary text-white"></div>
                <div class="col-md-6"><label class="form-label small text-white">Street Address</label><input type="text" name="address" value="{{ old('address', $institute->address) }}" class="form-control bg-dark border-secondary text-white"></div>
                <div class="col-md-3"><label class="form-label small text-white">Landmark</label><input type="text" name="landmark" value="{{ old('landmark', $institute->landmark) }}" class="form-control bg-dark border-secondary text-white"></div>
                <div class="col-md-3"><label class="form-label small text-white">Map Area Label</label><input type="text" name="map_area_label" value="{{ old('map_area_label', $institute->map_area_label) }}" class="form-control bg-dark border-secondary text-white"></div>
                <div class="col-md-3"><label class="form-label small text-white">Phone</label><input type="text" name="phone" value="{{ old('phone', $institute->phone) }}" class="form-control bg-dark border-secondary text-white"></div>
                <div class="col-md-3"><label class="form-label small text-white">Email</label><input type="email" name="email" value="{{ old('email', $institute->email) }}" class="form-control bg-dark border-secondary text-white"></div>
                <div class="col-md-3"><label class="form-label small text-white">Website</label><input type="text" name="website" value="{{ old('website', $institute->website) }}" class="form-control bg-dark border-secondary text-white"></div>
                <div class="col-md-3"><label class="form-label small text-white">Opening Hours</label><input type="text" name="opening_hours" value="{{ old('opening_hours', $institute->opening_hours) }}" class="form-control bg-dark border-secondary text-white"></div>
                <div class="col-12"><label class="form-label small text-white">Google Map Link</label><input type="text" name="google_map_url" value="{{ old('google_map_url', $institute->google_map_url) }}" class="form-control bg-dark border-secondary text-white"></div>

                @include('admin.partials.date-range-fields', ['model' => $institute])

                <div class="col-md-6"><label class="form-label small text-white">Custom SEO Title (Optional)</label><input type="text" name="seo_title" value="{{ old('seo_title', $institute->seo_title) }}" class="form-control bg-dark border-secondary text-white"></div>
                <div class="col-md-6"><label class="form-label small text-white">Custom Meta Description (Optional)</label><input type="text" name="meta_description" value="{{ old('meta_description', $institute->meta_description) }}" class="form-control bg-dark border-secondary text-white"></div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mb-5">
            <a href="{{ route('coaching-institutes.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            <button type="submit" class="btn btn-warning text-dark fw-bold px-5">
                <i class="fas fa-save me-1"></i> {{ $isEdit ? 'Update Institute' : 'Create Institute' }}
            </button>
        </div>
    </form>
</div>

<script>
const idxMap = {
    'quick-metrics-wrap': {{ count($quickMetrics) }},
    'about-cards-wrap': {{ count($aboutCards) }},
    'courses-wrap': {{ count($courses) }},
    'faculty-wrap': {{ count($faculty) }},
    'featured-facilities-wrap': {{ count($featuredFacilities) }},
    'facility-tags-wrap': {{ count($facilityTags) }},
    'gallery-wrap': {{ count($gallery) }},
    'result-stats-wrap': {{ count($resultStats) }},
    'toppers-wrap': {{ count($toppers) }},
    'custom-fields-wrap': {{ count($customFields) }},
};

function previewSingleFile(input, imgId) {
    const file = input.files && input.files[0];
    const img = document.getElementById(imgId);
    if (file && img) img.src = URL.createObjectURL(file);
}

function previewSingleUrl(input, imgId) {
    const img = document.getElementById(imgId);
    const val = (input.value || '').trim();
    if (img && val) img.src = val;
}

function previewRowFile(input) {
    const file = input.files && input.files[0];
    const img = input.closest('.repeater-row')?.querySelector('.row-img-preview');
    if (file && img) img.src = URL.createObjectURL(file);
}

function previewRowUrl(input) {
    const img = input.closest('.repeater-row')?.querySelector('.row-img-preview');
    const val = (input.value || '').trim();
    if (img && val) img.src = val;
}

function nextIdx(id) {
    idxMap[id] = (idxMap[id] || 0) + 1;
    return idxMap[id];
}

function appendRow(id, html) {
    const el = document.getElementById(id);
    if (!el) return;
    const div = document.createElement('div');
    div.innerHTML = html.trim();
    el.appendChild(div.firstElementChild);
}

function removeRow(btn) {
    btn.closest('.repeater-row')?.remove();
}

function addQuickMetricRow() {
    const i = nextIdx('quick-metrics-wrap');
    appendRow('quick-metrics-wrap', `
        <div class="row g-2 mb-2 align-items-center repeater-row">
            <div class="col-md-3"><input type="text" name="quick_metrics[${i}][icon]" value="school" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Icon"></div>
            <div class="col-md-4"><input type="text" name="quick_metrics[${i}][label]" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Label"></div>
            <div class="col-md-3"><input type="text" name="quick_metrics[${i}][value]" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Value"></div>
            <div class="col-md-1"><select name="quick_metrics[${i}][color]" class="form-select form-select-sm bg-dark border-secondary text-white"><option value="primary">primary</option><option value="secondary">secondary</option><option value="accent">accent</option></select></div>
            <div class="col-md-1 text-end"><button type="button" class="btn btn-outline-danger btn-sm" onclick="removeRow(this)">×</button></div>
        </div>`);
}

function addAboutCardRow() {
    const i = nextIdx('about-cards-wrap');
    appendRow('about-cards-wrap', `
        <div class="row g-2 mb-2 align-items-center repeater-row">
            <div class="col-md-2"><input type="text" name="about_cards[${i}][icon]" value="psychology" class="form-control form-control-sm bg-dark border-secondary text-white"></div>
            <div class="col-md-3"><input type="text" name="about_cards[${i}][title]" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Title"></div>
            <div class="col-md-6"><input type="text" name="about_cards[${i}][description]" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Description"></div>
            <div class="col-md-1 text-end"><button type="button" class="btn btn-outline-danger btn-sm" onclick="removeRow(this)">×</button></div>
        </div>`);
}

function addCourseRow() {
    const i = nextIdx('courses-wrap');
    appendRow('courses-wrap', `
        <div class="p-3 rounded-3 border border-secondary mb-3 repeater-row">
            <div class="row g-2">
                <div class="col-md-4"><input type="text" name="courses[${i}][title]" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Course Title"></div>
                <div class="col-md-3"><input type="text" name="courses[${i}][category_label]" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Category Label"></div>
                <div class="col-md-2"><input type="text" name="courses[${i}][category]" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Filter key"></div>
                <div class="col-md-2"><input type="text" name="courses[${i}][fee_label]" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Fee"></div>
                <div class="col-md-1 text-end"><button type="button" class="btn btn-outline-danger btn-sm" onclick="removeRow(this)">×</button></div>
                <div class="col-md-3"><input type="text" name="courses[${i}][duration]" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Duration"></div>
                <div class="col-md-3"><input type="text" name="courses[${i}][mode]" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Mode"></div>
                <div class="col-md-3"><input type="text" name="courses[${i}][badge_text]" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Badge text"></div>
                <div class="col-md-3"><select name="courses[${i}][badge_variant]" class="form-select form-select-sm bg-dark border-secondary text-white"><option value="success">Green Badge</option><option value="accent">Amber Badge</option></select></div>
                <div class="col-12"><input type="text" name="courses[${i}][details]" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Details"></div>
            </div>
        </div>`);
}

function addFacultyRow() {
    const i = nextIdx('faculty-wrap');
    appendRow('faculty-wrap', `
        <div class="p-3 rounded-3 border border-secondary mb-3 repeater-row">
            <div class="row g-2 align-items-center">
                <div class="col-md-3"><input type="text" name="faculty[${i}][name]" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Name"></div>
                <div class="col-md-3"><input type="text" name="faculty[${i}][role]" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Subject / Role"></div>
                <div class="col-md-2"><input type="text" name="faculty[${i}][experience]" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Experience"></div>
                <div class="col-md-3"><input type="text" name="faculty[${i}][qualification]" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Qualification"></div>
                <div class="col-md-1 text-end"><button type="button" class="btn btn-outline-danger btn-sm" onclick="removeRow(this)">×</button></div>
                <div class="col-md-5"><input type="text" name="faculty[${i}][bio]" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Short bio"></div>
                <div class="col-md-1 text-center"><img src="https://ui-avatars.com/api/?name=Mentor&background=2563EB&color=fff" class="row-img-preview rounded-circle border border-secondary" style="width: 36px; height: 36px; object-fit: cover;" alt="Faculty"></div>
                <div class="col-md-3"><input type="text" name="faculty[${i}][photo]" class="form-control form-control-sm bg-dark border-secondary text-secondary" placeholder="Photo URL" oninput="previewRowUrl(this)"></div>
                <div class="col-md-3"><input type="file" name="faculty_files[${i}]" class="form-control form-control-sm bg-dark border-secondary text-white" accept="image/*" onchange="previewRowFile(this)"></div>
            </div>
        </div>`);
}

function addFeaturedFacilityRow() {
    const i = nextIdx('featured-facilities-wrap');
    appendRow('featured-facilities-wrap', `
        <div class="row g-2 mb-2 align-items-center repeater-row">
            <div class="col-md-1 text-center"><img src="https://images.unsplash.com/photo-1580582932707-520aed937b7b?q=80&w=400&auto=format&fit=crop" class="row-img-preview rounded-2 border border-secondary" style="width: 48px; height: 34px; object-fit: cover;" alt="Facility"></div>
            <div class="col-md-2"><input type="text" name="featured_facilities[${i}][icon]" value="cast_for_education" class="form-control form-control-sm bg-dark border-secondary text-white"></div>
            <div class="col-md-2"><input type="text" name="featured_facilities[${i}][title]" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Title"></div>
            <div class="col-md-2"><input type="text" name="featured_facilities[${i}][subtitle]" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Subtitle"></div>
            <div class="col-md-2"><input type="text" name="featured_facilities[${i}][image]" class="form-control form-control-sm bg-dark border-secondary text-secondary" placeholder="Image URL" oninput="previewRowUrl(this)"></div>
            <div class="col-md-2"><input type="file" name="facility_files[${i}]" class="form-control form-control-sm bg-dark border-secondary text-white" accept="image/*" onchange="previewRowFile(this)"></div>
            <div class="col-md-1 text-end"><button type="button" class="btn btn-outline-danger btn-sm" onclick="removeRow(this)">×</button></div>
        </div>`);
}

function addFacilityTagRow() {
    const i = nextIdx('facility-tags-wrap');
    appendRow('facility-tags-wrap', `
        <div class="row g-2 mb-2 align-items-center repeater-row">
            <div class="col-md-4"><input type="text" name="facility_tags[${i}][icon]" value="check_circle" class="form-control form-control-sm bg-dark border-secondary text-white"></div>
            <div class="col-md-7"><input type="text" name="facility_tags[${i}][label]" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Label"></div>
            <div class="col-md-1 text-end"><button type="button" class="btn btn-outline-danger btn-sm" onclick="removeRow(this)">×</button></div>
        </div>`);
}

function addGalleryRow() {
    const i = nextIdx('gallery-wrap');
    appendRow('gallery-wrap', `
        <div class="row g-2 mb-2 align-items-center repeater-row">
            <div class="col-md-1 text-center"><img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=400&auto=format&fit=crop" class="row-img-preview rounded-2 border border-secondary" style="width: 48px; height: 34px; object-fit: cover;" alt="Gallery"></div>
            <div class="col-md-2"><input type="text" name="gallery[${i}][title]" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Caption"></div>
            <div class="col-md-3"><input type="text" name="gallery[${i}][image]" class="form-control form-control-sm bg-dark border-secondary text-secondary" placeholder="Image URL" oninput="previewRowUrl(this)"></div>
            <div class="col-md-2"><input type="file" name="gallery_files[${i}]" class="form-control form-control-sm bg-dark border-secondary text-white" accept="image/*" onchange="previewRowFile(this)"></div>
            <div class="col-md-2"><input type="text" name="gallery[${i}][video_url]" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Video URL"></div>
            <div class="col-md-1"><div class="form-check"><input class="form-check-input" type="checkbox" name="gallery[${i}][is_video]" value="1"><label class="form-check-label small text-white">Video</label></div></div>
            <div class="col-md-1 text-end"><button type="button" class="btn btn-outline-danger btn-sm" onclick="removeRow(this)">×</button></div>
        </div>`);
}

function addResultStatRow() {
    const i = nextIdx('result-stats-wrap');
    appendRow('result-stats-wrap', `
        <div class="row g-2 mb-2 align-items-center repeater-row">
            <div class="col-md-3"><input type="text" name="result_stats[${i}][value]" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Value"></div>
            <div class="col-md-6"><input type="text" name="result_stats[${i}][label]" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Label"></div>
            <div class="col-md-2"><select name="result_stats[${i}][color]" class="form-select form-select-sm bg-dark border-secondary text-white"><option value="primary">primary</option><option value="secondary">secondary</option><option value="accent">accent</option></select></div>
            <div class="col-md-1 text-end"><button type="button" class="btn btn-outline-danger btn-sm" onclick="removeRow(this)">×</button></div>
        </div>`);
}

function addTopperRow() {
    const i = nextIdx('toppers-wrap');
    appendRow('toppers-wrap', `
        <div class="row g-2 mb-2 align-items-center repeater-row">
            <div class="col-md-1 text-center"><img src="https://ui-avatars.com/api/?name=Topper&background=22C55E&color=fff" class="row-img-preview rounded-circle border border-secondary" style="width: 36px; height: 36px; object-fit: cover;" alt="Topper"></div>
            <div class="col-md-2"><input type="text" name="toppers[${i}][name]" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Name"></div>
            <div class="col-md-2"><input type="text" name="toppers[${i}][rank_badge]" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Rank Badge"></div>
            <div class="col-md-2"><input type="text" name="toppers[${i}][quote]" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Quote"></div>
            <div class="col-md-2"><input type="text" name="toppers[${i}][photo]" class="form-control form-control-sm bg-dark border-secondary text-secondary" placeholder="Photo URL" oninput="previewRowUrl(this)"></div>
            <div class="col-md-2"><input type="file" name="topper_files[${i}]" class="form-control form-control-sm bg-dark border-secondary text-white" accept="image/*" onchange="previewRowFile(this)"></div>
            <div class="col-md-1 text-end"><button type="button" class="btn btn-outline-danger btn-sm" onclick="removeRow(this)">×</button></div>
        </div>`);
}

function addCustomFieldRow() {
    const i = nextIdx('custom-fields-wrap');
    appendRow('custom-fields-wrap', `
        <div class="row g-2 mb-2 align-items-center repeater-row">
            <div class="col-md-3"><input type="text" name="enquiry_settings[custom_fields][${i}][label]" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Field Label (e.g. Target Year)"></div>
            <div class="col-md-2"><select name="enquiry_settings[custom_fields][${i}][type]" class="form-select form-select-sm bg-dark border-secondary text-white"><option value="text">Text</option><option value="number">Number</option><option value="email">Email</option><option value="select">Select</option></select></div>
            <div class="col-md-3"><input type="text" name="enquiry_settings[custom_fields][${i}][placeholder]" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Placeholder"></div>
            <div class="col-md-2"><input type="text" name="enquiry_settings[custom_fields][${i}][options]" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Select options (comma)"></div>
            <div class="col-md-1"><div class="form-check"><input class="form-check-input" type="checkbox" name="enquiry_settings[custom_fields][${i}][required]" value="1"><label class="form-check-label small text-white">Req</label></div></div>
            <div class="col-md-1 text-end"><button type="button" class="btn btn-outline-danger btn-sm" onclick="removeRow(this)">×</button></div>
        </div>`);
}
</script>
@endsection

