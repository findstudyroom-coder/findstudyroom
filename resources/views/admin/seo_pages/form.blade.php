@extends('admin.master')

@section('content')
@php
    $isEdit = $seoPage->exists;
    $action = $isEdit ? route('seo-pages.update', $seoPage->id) : route('seo-pages.store');
@endphp

<div class="container-fluid py-4" data-bs-theme="dark" style="max-width: 980px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-white mb-1">
                <i class="fas fa-tags text-warning me-2"></i> {{ $isEdit ? 'Edit SEO Settings' : 'Configure Page SEO' }}: {{ \Illuminate\Support\Str::limit($pageLabel, 50) }}
            </h4>
            <p class="small mb-0" style="color: #94a3b8;">Customize meta tags, keywords, canonical URL, Open Graph metadata, Schema type, and rich SEO content.</p>
        </div>
        <a href="{{ route('seo-pages.index') }}" class="btn btn-outline-light btn-sm px-3">
            <i class="fas fa-arrow-left me-1"></i> Back to SEO Manager
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger bg-danger bg-opacity-25 border-danger text-white mb-4">
            <ul class="mb-0 small">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Live Google SERP Preview -->
    <div class="card bg-dark border-secondary mb-4 p-4">
        <div class="small text-uppercase fw-bold text-info mb-2"><i class="fab fa-google me-1"></i> Live Search Snippet Preview</div>
        <div class="p-3 rounded-3" style="background: #ffffff; color: #202124;">
            <div id="serpUrl" class="small text-truncate" style="color: #006621; font-size: 12px;">{{ old('canonical_url', $seoPage->canonical_url) ?: url('/') }}</div>
            <div id="serpTitle" class="fw-semibold mt-0.5" style="color: #1a0dab; font-size: 18px;">{{ old('seo_title', $seoPage->seo_title) ?: 'SEO Title Preview' }}</div>
            <div id="serpDesc" class="mt-1" style="color: #4d5156; font-size: 13px;">{{ old('meta_description', $seoPage->meta_description) ?: 'Meta description preview appears here.' }}</div>
        </div>
    </div>

    <div class="card bg-dark border-secondary p-4">
        <form action="{{ $action }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if($isEdit) @method('PUT') @endif

            <input type="hidden" name="page_key" value="{{ old('page_key', $seoPage->page_key) }}">
            <input type="hidden" name="entity_type" value="{{ old('entity_type', $seoPage->entity_type) }}">
            <input type="hidden" name="entity_id" value="{{ old('entity_id', $seoPage->entity_id) }}">

            <div class="row g-3">
                @if(!$seoPage->page_key && !$seoPage->entity_type)
                    <div class="col-12">
                        <label class="form-label small text-white fw-bold">Route Path</label>
                        <input type="text" name="route_path" value="{{ old('route_path', $seoPage->route_path) }}" class="form-control bg-dark border-secondary text-white font-monospace" placeholder="/libraries/district/alwar">
                    </div>
                @else
                    <input type="hidden" name="route_path" value="{{ old('route_path', $seoPage->route_path) }}">
                @endif

                <div class="col-md-12">
                    <div class="d-flex justify-content-between">
                        <label class="form-label small text-white fw-bold">SEO Title (Target: 50–60 characters)</label>
                        <span id="titleCounter" class="small fw-bold text-info">0 / 60</span>
                    </div>
                    <input type="text" id="seoTitleInput" name="seo_title" value="{{ old('seo_title', $seoPage->seo_title) }}" class="form-control bg-dark border-secondary text-white" placeholder="50-60 character concise SEO title">
                </div>

                <div class="col-md-12">
                    <div class="d-flex justify-content-between">
                        <label class="form-label small text-white fw-bold">Meta Description (Target: 140–160 characters)</label>
                        <span id="descCounter" class="small fw-bold text-info">0 / 160</span>
                    </div>
                    <textarea id="metaDescInput" name="meta_description" rows="2" class="form-control bg-dark border-secondary text-white" placeholder="140-160 character natural description matching page search intent...">{{ old('meta_description', $seoPage->meta_description) }}</textarea>
                </div>

                <div class="col-md-4">
                    <label class="form-label small text-white fw-bold">Primary Focus Keyword</label>
                    <input type="text" name="focus_keyword" value="{{ old('focus_keyword', $seoPage->focus_keyword) }}" class="form-control bg-dark border-secondary text-white" placeholder="e.g. best libraries in Alwar">
                </div>

                <div class="col-md-4">
                    <label class="form-label small text-white fw-bold">Meta Robots</label>
                    <select name="meta_robots" class="form-select bg-dark border-secondary text-white">
                        @foreach(['index, follow', 'noindex, follow', 'index, nofollow', 'noindex, nofollow'] as $rb)
                            <option value="{{ $rb }}" {{ old('meta_robots', $seoPage->meta_robots ?: 'index, follow') === $rb ? 'selected' : '' }}>{{ $rb }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label small text-white fw-bold">Schema Type</label>
                    <select name="schema_type" class="form-select bg-dark border-secondary text-white">
                        @foreach(['WebPage', 'WebSite', 'Organization', 'CollectionPage', 'Library', 'LocalBusiness', 'EducationalOrganization', 'Person', 'Article', 'FAQPage'] as $sc)
                            <option value="{{ $sc }}" {{ old('schema_type', $seoPage->schema_type ?: 'WebPage') === $sc ? 'selected' : '' }}>{{ $sc }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label small text-white fw-bold">Secondary Keywords (Comma-separated)</label>
                    <textarea name="secondary_keywords" rows="2" class="form-control bg-dark border-secondary text-white" placeholder="reading rooms in city, quiet study hall, AC library">{{ old('secondary_keywords', $seoPage->secondary_keywords) }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label small text-white fw-bold">Long-Tail Keywords (Comma-separated)</label>
                    <textarea name="long_tail_keywords" rows="2" class="form-control bg-dark border-secondary text-white" placeholder="best AC study library near railway station">{{ old('long_tail_keywords', $seoPage->long_tail_keywords) }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label small text-white fw-bold">Custom H1 Heading Override</label>
                    <input type="text" name="seo_heading" value="{{ old('seo_heading', $seoPage->seo_heading) }}" class="form-control bg-dark border-secondary text-white">
                </div>

                <div class="col-md-6">
                    <label class="form-label small text-white fw-bold">Canonical URL</label>
                    <input type="text" id="canonicalInput" name="canonical_url" value="{{ old('canonical_url', $seoPage->canonical_url) }}" class="form-control bg-dark border-secondary text-white font-monospace">
                </div>

                <div class="col-md-12">
                    <div class="d-flex justify-content-between">
                        <label class="form-label small text-white fw-bold">On-Page SEO Content Override (Optional — 300–500 words)</label>
                        <span id="wordCounter" class="small" style="color: #94a3b8;">0 words</span>
                    </div>
                    <textarea id="seoContentInput" name="seo_content" rows="5" class="form-control bg-dark border-secondary text-white" placeholder="Leave blank to render auto-generated unique dynamic page guide, or write custom 300-500 word SEO prose...">{{ old('seo_content', $seoPage->seo_content) }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label small text-white fw-bold">Open Graph Title (Defaults to SEO Title)</label>
                    <input type="text" name="og_title" value="{{ old('og_title', $seoPage->og_title) }}" class="form-control bg-dark border-secondary text-white">
                </div>

                <div class="col-md-6">
                    <label class="form-label small text-white fw-bold">Open Graph Description</label>
                    <input type="text" name="og_description" value="{{ old('og_description', $seoPage->og_description) }}" class="form-control bg-dark border-secondary text-white">
                </div>

                <div class="col-md-6">
                    <label class="form-label small text-white fw-bold">Upload OG Image (Optional)</label>
                    <input type="file" name="og_image_file" class="form-control bg-dark border-secondary text-white" accept="image/*">
                </div>

                <div class="col-md-6">
                    <label class="form-label small text-white fw-bold">OR OG Image URL</label>
                    <input type="text" name="og_image" value="{{ old('og_image', $seoPage->og_image) }}" class="form-control bg-dark border-secondary text-white font-monospace">
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top border-secondary">
                <a href="{{ route('seo-pages.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                <button type="submit" class="btn btn-warning text-dark fw-bold px-4">
                    <i class="fas fa-save me-1"></i> Save SEO Settings
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const titleEl = document.getElementById('seoTitleInput');
    const descEl = document.getElementById('metaDescInput');
    const canonEl = document.getElementById('canonicalInput');
    const contentEl = document.getElementById('seoContentInput');

    const titleCounter = document.getElementById('titleCounter');
    const descCounter = document.getElementById('descCounter');
    const wordCounter = document.getElementById('wordCounter');

    const serpTitle = document.getElementById('serpTitle');
    const serpDesc = document.getElementById('serpDesc');
    const serpUrl = document.getElementById('serpUrl');

    function updateCounters() {
        const tLen = titleEl.value.trim().length;
        const dLen = descEl.value.trim().length;
        const words = contentEl.value.trim() ? contentEl.value.trim().split(/\s+/).length : 0;

        titleCounter.textContent = `${tLen} / 60`;
        titleCounter.className = 'small fw-bold ' + (tLen >= 45 && tLen <= 60 ? 'text-success' : 'text-warning');

        descCounter.textContent = `${dLen} / 160`;
        descCounter.className = 'small fw-bold ' + (dLen >= 135 && dLen <= 160 ? 'text-success' : 'text-warning');

        wordCounter.textContent = `${words} words`;

        serpTitle.textContent = titleEl.value.trim() || 'SEO Title Preview';
        serpDesc.textContent = descEl.value.trim() || 'Meta description preview appears here.';
        if (canonEl && canonEl.value.trim()) {
            serpUrl.textContent = canonEl.value.trim();
        }
    }

    [titleEl, descEl, canonEl, contentEl].forEach(el => el && el.addEventListener('input', updateCounters));
    updateCounters();
});
</script>
@endsection
