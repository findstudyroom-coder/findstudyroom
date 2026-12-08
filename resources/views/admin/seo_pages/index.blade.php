@extends('admin.master')

@section('content')
<div class="container-fluid py-4" data-bs-theme="dark">

    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold text-white mb-1">
                <i class="fas fa-search-location text-warning me-2"></i> Dynamic SEO Manager
            </h3>
            <p class="small mb-0" style="color: #94a3b8;">
                Manage meta titles (50–60 chars), meta descriptions (140–160 chars), focus keywords, canonical URLs, OG images, schemas, and custom SEO content across all pages.
            </p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('seo-pages.audit') }}" class="btn btn-outline-info btn-sm px-3 fw-bold">
                <i class="fas fa-stethoscope me-1"></i> Run SEO Audit
            </a>
            <a href="{{ route('seo-pages.create') }}" class="btn btn-warning btn-sm px-3 fw-bold text-dark">
                <i class="fas fa-plus-circle me-1"></i> Add Custom Path SEO
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success bg-success bg-opacity-25 border-success text-white alert-dismissible fade show mb-4">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Stats -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card bg-dark border-secondary p-3">
                <div class="small fw-semibold" style="color: #94a3b8;">Total Indexable Entries</div>
                <div class="h3 fw-bold text-white mt-1 mb-0">{{ number_format($stats['total']) }}</div>
                <div class="small mt-1" style="color: #94a3b8; font-size: 11px;">Core, libraries, tutors, coachings, blogs, states &amp; districts</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-dark border-info border-opacity-50 p-3">
                <div class="small fw-semibold text-info">Admin Customized Overrides</div>
                <div class="h3 fw-bold text-info mt-1 mb-0">{{ number_format($stats['customized']) }}</div>
                <div class="small mt-1" style="color: #94a3b8; font-size: 11px;">Saved in <code>seo_pages</code> table</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-dark border-success border-opacity-50 p-3">
                <div class="small fw-semibold text-success">Optimal Title Coverage</div>
                <div class="h3 fw-bold text-success mt-1 mb-0">{{ number_format($stats['optimal_titles']) }}</div>
                <div class="small mt-1" style="color: #94a3b8; font-size: 11px;">Pages within 45–65 character target</div>
            </div>
        </div>
    </div>

    <!-- Search & Filter -->
    <div class="card bg-dark border-secondary mb-4 p-3">
        <form method="GET" action="{{ route('seo-pages.index') }}" class="row g-2 align-items-center">
            <div class="col-md-6">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Search page title, keyword, or path...">
            </div>
            <div class="col-md-4">
                <select name="type" class="form-select form-select-sm bg-dark border-secondary text-white">
                    <option value="">All Page Types</option>
                    @foreach(['Core', 'Library', 'Coaching', 'Tutor', 'Blog', 'State', 'District', 'Custom'] as $typeOpt)
                        <option value="{{ $typeOpt }}" {{ request('type') === $typeOpt ? 'selected' : '' }}>{{ $typeOpt }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-warning btn-sm fw-bold flex-grow-1">Filter</button>
                @if(request()->anyFilled(['search', 'type']))
                    <a href="{{ route('seo-pages.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="card bg-dark border-secondary overflow-hidden">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 95px;">Type</th>
                        <th style="min-width: 220px;">Page / Entity</th>
                        <th style="min-width: 260px;">SEO Title &amp; Meta Description</th>
                        <th style="min-width: 170px;">Focus Keyword</th>
                        <th style="width: 130px;">Schema &amp; Robots</th>
                        <th style="width: 150px;" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($paginated as $row)
                    @php
                        $titleLen = mb_strlen($row['title']);
                        $descLen = mb_strlen($row['description']);
                    @endphp
                    <tr>
                        <td>
                            <span class="badge bg-secondary text-white">{{ $row['type'] }}</span>
                            @if($row['is_customized'])
                                <span class="badge bg-info text-dark mt-1 d-inline-block" style="font-size: 9px;">Custom</span>
                            @else
                                <span class="badge bg-dark border border-secondary text-light mt-1 d-inline-block" style="font-size: 9px;">Auto</span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-bold text-white">{{ \Illuminate\Support\Str::limit($row['label'], 45) }}</div>
                            <a href="{{ $row['url'] }}" target="_blank" class="small font-monospace text-info text-decoration-none" style="font-size: 11px;">
                                {{ $row['route_path'] }} <i class="fas fa-external-link-alt ms-1" style="font-size: 9px;"></i>
                            </a>
                        </td>
                        <td>
                            <div class="small text-white fw-semibold">
                                {{ $row['title'] }}
                                <span class="badge {{ $titleLen >= 45 && $titleLen <= 62 ? 'bg-success' : 'bg-warning text-dark' }} ms-1" style="font-size: 9px;">{{ $titleLen }}c</span>
                            </div>
                            <div class="small mt-1" style="color: #94a3b8; font-size: 11px;">
                                {{ \Illuminate\Support\Str::limit($row['description'], 110) }}
                                <span class="badge {{ $descLen >= 120 && $descLen <= 162 ? 'bg-success' : 'bg-warning text-dark' }} ms-1" style="font-size: 9px;">{{ $descLen }}c</span>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-dark border border-info text-info text-wrap text-start">{{ $row['focus_keyword'] ?: '—' }}</span>
                        </td>
                        <td>
                            <div class="small text-warning fw-semibold" style="font-size: 11px;">{{ $row['schema_type'] }}</div>
                            <div class="small font-monospace" style="color: #94a3b8; font-size: 10px;">{{ $row['meta_robots'] }}</div>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                @if($row['override_id'])
                                    <a href="{{ route('seo-pages.edit', $row['override_id']) }}" class="btn btn-warning btn-sm fw-bold text-dark" title="Edit SEO">
                                        <i class="fas fa-edit me-1"></i> Edit SEO
                                    </a>
                                    <form action="{{ route('seo-pages.destroy', $row['override_id']) }}" method="POST" onsubmit="return confirm('Reset to dynamic auto-generated SEO?');" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Reset to Auto">
                                            <i class="fas fa-undo"></i>
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('seo-pages.manage', array_filter([
                                        'page_key' => $row['page_key'],
                                        'entity_type' => $row['entity_type'],
                                        'entity_id' => $row['entity_id'],
                                        'route_path' => $row['route_path'],
                                    ])) }}" class="btn btn-outline-warning btn-sm fw-bold">
                                        <i class="fas fa-sliders-h me-1"></i> Customize
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5" style="color: #94a3b8;">No matching SEO entries found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($paginated->hasPages())
        <div class="card-footer bg-dark border-secondary py-3">
            {{ $paginated->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>
@endsection
