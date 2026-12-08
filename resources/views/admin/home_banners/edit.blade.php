@extends('admin.master')

@section('content')
<div class="container-fluid py-4" data-bs-theme="dark" style="max-width: 900px;">

    <!-- Header & Back Button -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1 text-white"><i class="fas fa-edit text-warning me-2"></i> Edit Home Page Hero Banner</h4>
            <p class="text-muted small mb-0">Update headline, linking destination URL, background image, or slide order.</p>
        </div>
        <a href="{{ route('home-banners.index') }}" class="btn btn-outline-light btn-sm px-3">
            <i class="fas fa-arrow-left me-1"></i> Back to Banners
        </a>
    </div>

    <!-- Error Alerts -->
    @if($errors->any())
        <div class="alert alert-danger border-0 rounded-3 shadow-sm bg-danger text-white mb-4">
            <ul class="mb-0 small">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card bg-dark border-secondary rounded-3 shadow-sm p-4">
        <form action="{{ route('home-banners.update', $banner->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- 1. Tag & Badge Styling -->
            <div class="row g-3 mb-4 pb-3 border-bottom border-secondary">
                <div class="col-12"><strong class="text-warning small text-uppercase">1. Banner Category Tag</strong></div>
                <div class="col-md-7">
                    <label class="form-label small text-muted">Tag / Badge Label (Optional)</label>
                    <input type="text" name="tag" class="form-control bg-dark border-secondary text-white" placeholder="e.g. COACHING SPOTLIGHT, PREMIUM STUDY SPACES" value="{{ old('tag', $banner->tag) }}">
                    <small class="text-secondary" style="font-size: 11px;">Displays as an uppercase pill badge above the headline.</small>
                </div>
                <div class="col-md-5">
                    <label class="form-label small text-muted">Tag Badge Style Preset</label>
                    <select name="tag_border" class="form-select bg-dark border-secondary text-white">
                        <option value="border-teal-400/50 bg-teal-500/10 text-teal-300" {{ old('tag_border', $banner->tag_border) == 'border-teal-400/50 bg-teal-500/10 text-teal-300' ? 'selected' : '' }}>Teal (Default)</option>
                        <option value="border-cyan-400/50 bg-cyan-500/10 text-cyan-300" {{ old('tag_border', $banner->tag_border) == 'border-cyan-400/50 bg-cyan-500/10 text-cyan-300' ? 'selected' : '' }}>Cyan Blue</option>
                        <option value="border-emerald-400/50 bg-emerald-500/10 text-emerald-300" {{ old('tag_border', $banner->tag_border) == 'border-emerald-400/50 bg-emerald-500/10 text-emerald-300' ? 'selected' : '' }}>Emerald Green</option>
                        <option value="border-amber-400/50 bg-amber-500/10 text-amber-300" {{ old('tag_border', $banner->tag_border) == 'border-amber-400/50 bg-amber-500/10 text-amber-300' ? 'selected' : '' }}>Amber Gold</option>
                        <option value="border-purple-400/50 bg-purple-500/10 text-purple-300" {{ old('tag_border', $banner->tag_border) == 'border-purple-400/50 bg-purple-500/10 text-purple-300' ? 'selected' : '' }}>Purple</option>
                        <option value="border-rose-400/50 bg-rose-500/10 text-rose-300" {{ old('tag_border', $banner->tag_border) == 'border-rose-400/50 bg-rose-500/10 text-rose-300' ? 'selected' : '' }}>Rose Red</option>
                    </select>
                </div>
            </div>

            <!-- 2. Headline & Yellow Highlight -->
            <div class="row g-3 mb-4 pb-3 border-bottom border-secondary">
                <div class="col-12">
                    <strong class="text-warning small text-uppercase">2. Headline &amp; Signature Highlight</strong>
                    <div class="small text-secondary mt-0.5">The highlighted text will automatically appear in a bright yellow rounded highlight box.</div>
                </div>

                <div class="col-md-3">
                    <label class="form-label small text-muted">Title Prefix</label>
                    <input type="text" name="title_pre" class="form-control bg-dark border-secondary text-white" placeholder="e.g. Top , Book , Learn " value="{{ old('title_pre', $banner->title_pre) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label small text-warning fw-bold">Yellow Highlighted Phrase (Optional)</label>
                    <input type="text" name="highlight" class="form-control bg-dark border-warning text-white fw-bold" placeholder="e.g. UPSC, NEET & JEE or leave blank for image-only banner" value="{{ old('highlight', $banner->highlight) }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label small text-muted">Title Suffix</label>
                    <input type="text" name="title_post" class="form-control bg-dark border-secondary text-white" placeholder="e.g. Coaching, Tutors" value="{{ old('title_post', $banner->title_post) }}">
                </div>
            </div>

            <!-- 3. Button Text & Linking URL -->
            <div class="row g-3 mb-4 pb-3 border-bottom border-secondary">
                <div class="col-12"><strong class="text-warning small text-uppercase">3. Call to Action &amp; Linking URL</strong></div>

                <div class="col-md-4">
                    <label class="form-label small text-muted">Button Label (Optional)</label>
                    <input type="text" name="btn_text" class="form-control bg-dark border-secondary text-white" placeholder="Leave blank to hide button" value="{{ old('btn_text', $banner->btn_text) }}">
                </div>

                <div class="col-md-8">
                    <label class="form-label small text-info fw-bold"><i class="fas fa-link me-1"></i> Linking URL (Destination, Optional)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-secondary bg-opacity-25 border-secondary text-info"><i class="fas fa-globe"></i></span>
                        <input type="text" name="btn_link" class="form-control bg-dark border-secondary text-white font-monospace" placeholder="e.g. /the-movement or /all-libraries or https://..." value="{{ old('btn_link', $banner->btn_link) }}">
                    </div>
                    <div class="small text-secondary mt-1" style="font-size: 11px;">
                        Quick presets: 
                        <a href="javascript:void(0);" onclick="setLink('/the-movement')" class="text-teal-400 text-decoration-none me-2">/the-movement</a>
                        <a href="javascript:void(0);" onclick="setLink('/all-libraries')" class="text-teal-400 text-decoration-none me-2">/all-libraries</a>
                        <a href="javascript:void(0);" onclick="setLink('/all-tutors')" class="text-teal-400 text-decoration-none me-2">/all-tutors</a>
                        <a href="javascript:void(0);" onclick="setLink('/sports-and-hobby')" class="text-teal-400 text-decoration-none">/sports-and-hobby</a>
                    </div>
                </div>
            </div>

            <!-- 4. Background Image (Desktop & Mobile) -->
            <div class="row g-3 mb-4 pb-3 border-bottom border-secondary">
                <div class="col-12">
                    <strong class="text-warning small text-uppercase">4. Banner Images (Desktop &amp; Mobile)</strong>
                    <div class="small text-secondary mt-0.5">Upload a separate mobile image so wide desktop banners never clip on small screens.</div>
                </div>

                @if($banner->bg_img)
                <div class="col-md-6">
                    <div class="p-2.5 rounded-3 border border-secondary d-flex align-items-center gap-3" style="background: rgba(255, 255, 255, 0.03);">
                        <img src="{{ $banner->image_url }}" alt="Current Desktop Background" style="width: 90px; height: 52px; object-fit: cover; border-radius: 6px;">
                        <div class="overflow-hidden">
                            <div class="text-white small fw-bold">Current Desktop Image</div>
                            <div class="text-secondary font-monospace text-truncate" style="font-size: 11px;">{{ $banner->bg_img }}</div>
                        </div>
                    </div>
                </div>
                @endif

                @if($banner->mobile_bg_img)
                <div class="col-md-6">
                    <div class="p-2.5 rounded-3 border border-info border-opacity-50 d-flex align-items-center gap-3" style="background: rgba(14, 165, 233, 0.06);">
                        <img src="{{ $banner->mobile_image_url }}" alt="Current Mobile Background" style="width: 90px; height: 52px; object-fit: cover; border-radius: 6px;">
                        <div class="overflow-hidden">
                            <div class="text-info small fw-bold"><i class="fas fa-mobile-alt me-1"></i> Current Mobile Image</div>
                            <div class="text-secondary font-monospace text-truncate" style="font-size: 11px;">{{ $banner->mobile_bg_img }}</div>
                        </div>
                    </div>
                </div>
                @endif

                <div class="col-md-6">
                    <label class="form-label small text-muted">Upload New Desktop Image (Replaces current)</label>
                    <input type="file" name="bg_image_file" class="form-control bg-dark border-secondary text-white" accept="image/*">
                </div>

                <div class="col-md-6">
                    <label class="form-label small text-muted">OR Desktop External Image URL</label>
                    <input type="text" name="bg_img" class="form-control bg-dark border-secondary text-white font-monospace" placeholder="https://images.unsplash.com/..." value="{{ old('bg_img', $banner->bg_img) }}">
                </div>

                <div class="col-md-6 mt-3">
                    <label class="form-label small text-info fw-bold"><i class="fas fa-mobile-alt me-1"></i> Upload Mobile Image (Recommended: 800×450)</label>
                    <input type="file" name="mobile_bg_image_file" class="form-control bg-dark border-info text-white" accept="image/*">
                </div>

                <div class="col-md-6 mt-3">
                    <label class="form-label small text-info">OR Mobile External Image URL (Leave blank for fallback)</label>
                    <input type="text" name="mobile_bg_img" class="form-control bg-dark border-secondary text-white font-monospace" placeholder="Leave blank to fall back to desktop image" value="{{ old('mobile_bg_img', $banner->mobile_bg_img) }}">
                </div>
            </div>

            <!-- 5. Order, Schedule Dates & Status -->
            <div class="row g-3 mb-4">
                <div class="col-12"><strong class="text-warning small text-uppercase">5. Schedule Window &amp; Status</strong></div>
                @include('admin.partials.date-range-fields', ['model' => $banner])
                <div class="col-md-6">
                    <label class="form-label small text-muted">Display Order No.</label>
                    <input type="number" name="order_no" class="form-control bg-dark border-secondary text-white" value="{{ old('order_no', $banner->order_no) }}" min="1">
                    <small class="text-secondary" style="font-size: 11px;">Lower numbers appear first in the auto-slide sequence.</small>
                </div>

                <div class="col-md-6 d-flex align-items-center pt-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="status" id="statusSwitch" value="1" {{ old('status', $banner->status) ? 'checked' : '' }}>
                        <label class="form-check-label text-white small fw-bold" for="statusSwitch">
                            Activate on live homepage rotation
                        </label>
                    </div>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="d-flex justify-content-end gap-2 pt-3 border-top border-secondary">
                <a href="{{ route('home-banners.index') }}" class="btn btn-outline-secondary px-3">Cancel</a>
                <button type="submit" class="btn btn-warning text-dark fw-bold px-4 shadow-sm">
                    <i class="fas fa-check-circle me-1"></i> Update Banner
                </button>
            </div>
        </form>
    </div>

</div>

<script>
function setLink(val) {
    document.querySelector('input[name="btn_link"]').value = val;
}
</script>
@endsection
