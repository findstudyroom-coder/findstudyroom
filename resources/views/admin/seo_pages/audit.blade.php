@extends('admin.master')

@section('content')
<div class="container-fluid py-4" data-bs-theme="dark">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-white mb-1">
                <i class="fas fa-stethoscope text-info me-2"></i> Technical &amp; On-Page SEO Audit
            </h3>
            <p class="small mb-0" style="color: #94a3b8;">Automated validation across core pages, libraries, tutors, coachings, and published blogs.</p>
        </div>
        <a href="{{ route('seo-pages.index') }}" class="btn btn-outline-light btn-sm px-3">
            <i class="fas fa-arrow-left me-1"></i> Back to SEO Manager
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card bg-dark border-secondary p-3">
                <div class="small" style="color: #94a3b8;">Pages Audited</div>
                <div class="h3 fw-bold text-white mt-1 mb-0">{{ $summary['total'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card bg-dark border-success border-opacity-50 p-3">
                <div class="small text-success">Passing All Checks</div>
                <div class="h3 fw-bold text-success mt-1 mb-0">{{ $summary['passed'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card bg-dark border-warning border-opacity-50 p-3">
                <div class="small text-warning">Warnings</div>
                <div class="h3 fw-bold text-warning mt-1 mb-0">{{ $summary['warnings'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card bg-dark border-info border-opacity-50 p-3">
                <div class="small text-info">Duplicate Titles / Descs</div>
                <div class="h3 fw-bold text-info mt-1 mb-0">{{ $summary['duplicate_titles'] }} / {{ $summary['duplicate_descriptions'] }}</div>
            </div>
        </div>
    </div>

    <div class="card bg-dark border-secondary overflow-hidden">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Page</th>
                        <th>Title (Chars)</th>
                        <th>Description (Chars)</th>
                        <th>Focus Keyword</th>
                        <th>Status / Findings</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($checkedPages as $item)
                    <tr>
                        <td>
                            <div class="fw-bold text-white small">{{ $item['label'] }}</div>
                            <a href="{{ $item['url'] }}" target="_blank" class="font-monospace text-info text-decoration-none" style="font-size: 11px;">{{ $item['url'] }}</a>
                        </td>
                        <td>
                            <span class="small text-white">{{ $item['title'] }}</span>
                            <span class="badge bg-secondary ms-1">{{ $item['title_len'] }}</span>
                        </td>
                        <td>
                            <span class="small" style="color: #94a3b8;">{{ \Illuminate\Support\Str::limit($item['description'], 80) }}</span>
                            <span class="badge bg-secondary ms-1">{{ $item['desc_len'] }}</span>
                        </td>
                        <td><span class="badge bg-dark border border-info text-info">{{ $item['focus_keyword'] ?: '—' }}</span></td>
                        <td>
                            @if($item['status'] === 'Pass')
                                <span class="badge bg-success"><i class="fas fa-check me-1"></i> Pass</span>
                            @else
                                @foreach($item['issues'] as $msg)
                                    <div class="badge bg-warning text-dark d-block mb-1 text-start">{{ $msg }}</div>
                                @endforeach
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
