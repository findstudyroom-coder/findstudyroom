@extends('admin.master')

@section('content')
<style>
    .stat-card-custom {
        background: #131d32;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 14px;
        padding: 18px;
        transition: all 0.2s ease;
        position: relative;
        overflow: hidden;
        height: 100%;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.25);
    }
    .stat-card-custom:hover {
        transform: translateY(-2px);
        border-color: rgba(255, 255, 255, 0.18);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.5);
    }
    .stat-label-text {
        color: #94a3b8;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
    }
    .stat-number-text {
        font-size: 26px;
        font-weight: 800;
        color: #ffffff;
        line-height: 1.2;
        margin-top: 6px;
        margin-bottom: 0;
        font-family: monospace, sans-serif;
    }
    .stat-icon-badge {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
    }

    .admin-index-table {
        width: 100%;
        --bs-table-bg: #131d32 !important;
        --bs-table-striped-bg: #131d32 !important;
        --bs-table-hover-bg: #1e293b !important;
        --bs-table-color: #f1f5f9 !important;
        background-color: #131d32 !important;
        color: #f1f5f9 !important;
        border-color: rgba(255, 255, 255, 0.08) !important;
        margin-bottom: 0;
    }
    .admin-index-table th, 
    .admin-index-table td {
        background-color: #131d32 !important;
        border-color: rgba(255, 255, 255, 0.08) !important;
        color: #f1f5f9 !important;
        padding: 14px 16px;
        vertical-align: middle;
    }
    .admin-index-table thead th {
        background-color: #0f172a !important;
        color: #94a3b8 !important;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        font-weight: 700;
        border-bottom: 2px solid rgba(255, 255, 255, 0.12) !important;
        padding-top: 14px;
        padding-bottom: 14px;
    }
    .admin-index-table tbody tr:hover td {
        background-color: #1a2744 !important;
    }

    .banner-thumb {
        width: 72px;
        height: 44px;
        border-radius: 8px;
        object-fit: cover;
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
    }
</style>

<div class="container-fluid py-3 px-3 px-md-4">

    <!-- Header & Action Buttons -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <div class="d-flex align-items-center gap-2">
                <span class="fs-4">🖼️</span>
                <h4 class="fw-bold mb-0 text-white">Home Page Hero Banners</h4>
            </div>
            <p class="small mb-0 mt-1" style="color: #94a3b8;">Manage the dynamic rotating hero banners, highlight texts, and linking URLs on the homepage.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('home-banners.create') }}" class="btn btn-warning btn-sm px-3 fw-bold rounded-3 text-dark d-flex align-items-center gap-2 shadow-sm">
                <i class="fas fa-plus-circle"></i>
                <span>Add New Banner</span>
            </a>
            <a href="{{ url('/') }}" target="_blank" class="btn btn-outline-light btn-sm px-3 rounded-3 d-flex align-items-center gap-2" style="border-color: rgba(255,255,255,0.2);">
                <i class="fas fa-external-link-alt text-teal-400"></i>
                <span>View Live Homepage</span>
            </a>
        </div>
    </div>

    <!-- Flash Notification -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 rounded-3 shadow-sm bg-success text-white mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- 3 Summary Stats -->
    <div class="row g-3 mb-4">
        <!-- Total Banners -->
        <div class="col-12 col-md-4">
            <div class="stat-card-custom">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="stat-label-text">Total Banners</span>
                    <div class="stat-icon-badge" style="background: rgba(14, 165, 233, 0.15); color: #38bdf8;">
                        <i class="fas fa-images"></i>
                    </div>
                </div>
                <div class="stat-number-text">{{ number_format($stats['total']) }}</div>
                <div class="small mt-1" style="color: #94a3b8; font-size: 11px;">Configured hero slides</div>
            </div>
        </div>

        <!-- Active Banners -->
        <div class="col-12 col-md-4">
            <div class="stat-card-custom" style="border-left: 3px solid #22c55e;">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="stat-label-text text-success">Active Slides</span>
                    <div class="stat-icon-badge" style="background: rgba(34, 197, 94, 0.15); color: #22c55e;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
                <div class="stat-number-text text-success">{{ number_format($stats['active']) }}</div>
                <div class="small mt-1" style="color: #86efac; font-size: 11px;">Live on homepage rotation</div>
            </div>
        </div>

        <!-- Inactive Banners -->
        <div class="col-12 col-md-4">
            <div class="stat-card-custom" style="border-left: 3px solid #ef4444;">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="stat-label-text text-danger">Inactive / Hidden</span>
                    <div class="stat-icon-badge" style="background: rgba(239, 68, 68, 0.15); color: #ef4444;">
                        <i class="fas fa-ban"></i>
                    </div>
                </div>
                <div class="stat-number-text text-danger">{{ number_format($stats['inactive']) }}</div>
                <div class="small mt-1" style="color: #fca5a5; font-size: 11px;">Drafted or disabled</div>
            </div>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="card p-3 mb-4 rounded-3 shadow-sm border-0" style="background: #131d32; border: 1px solid rgba(255, 255, 255, 0.08) !important;">
        <form method="GET" action="{{ route('home-banners.index') }}" class="row g-2 align-items-center">
            <div class="col-md-7">
                <div class="input-group input-group-sm">
                    <span class="input-group-text border-0" style="background: #1e293b; color: #94a3b8;"><i class="fas fa-search"></i></span>
                    <input type="text" name="search" class="form-control form-control-sm text-white border-0" style="background: #1e293b;" placeholder="Search by title, highlight text, button text, or linking URL..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm text-white border-0" style="background: #1e293b;">
                    <option value="">All Statuses</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active Only</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive Only</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-warning btn-sm w-100 fw-bold shadow-sm"><i class="fas fa-filter me-1"></i> Filter</button>
                @if(request()->anyFilled(['search', 'status']))
                    <a href="{{ route('home-banners.index') }}" class="btn btn-outline-secondary btn-sm" title="Clear"><i class="fas fa-times"></i></a>
                @endif
            </div>
        </form>
    </div>

    <!-- Banners Table Card -->
    <div class="card rounded-3 shadow-sm overflow-hidden border-0" style="background: #131d32; border: 1px solid rgba(255, 255, 255, 0.08) !important;">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle admin-index-table mb-0">
                <thead>
                    <tr>
                        <th style="width: 45px; text-align: center;">#</th>
                        <th style="width: 85px;">Image</th>
                        <th style="min-width: 200px;">Tag &amp; Headline</th>
                        <th style="min-width: 130px;">Button Text</th>
                        <th style="min-width: 220px;">Linking URL</th>
                        <th style="min-width: 160px;">Start – End Date</th>
                        <th style="width: 70px; text-align: center;">Order</th>
                        <th style="width: 100px; text-align: center;">Status</th>
                        <th class="text-end" style="width: 110px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($banners as $banner)
                    <tr>
                        <td class="text-center">
                            <span class="text-secondary fw-bold font-monospace" style="font-size: 12px;">{{ $loop->iteration }}</span>
                        </td>
                        <td>
                            <div class="d-flex flex-column gap-1">
                                <img src="{{ $banner->image_url }}" class="banner-thumb" alt="Desktop Background" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=2000&auto=format&fit=crop';">
                                @if($banner->mobile_bg_img)
                                    <span class="badge bg-info bg-opacity-25 text-info border border-info border-opacity-50" style="font-size: 9px; width: fit-content;">
                                        <i class="fas fa-mobile-alt me-1"></i>Mobile Set
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td>
                            @if($banner->tag)
                                <span class="badge bg-dark border border-teal-500/40 text-teal-400 font-monospace text-uppercase py-0.5 px-2 mb-1 d-inline-block" style="font-size: 10px;">
                                    {{ $banner->tag }}
                                </span>
                            @endif
                            @if($banner->title_pre || $banner->highlight || $banner->title_post)
                                <div class="fw-bold text-white fs-6">
                                    {{ $banner->title_pre }}@if($banner->highlight)<span class="text-warning px-1 rounded" style="background: rgba(245, 158, 11, 0.2);">{{ $banner->highlight }}</span>@endif{{ $banner->title_post }}
                                </div>
                            @elseif(!$banner->tag)
                                <span class="text-muted small fst-italic">Image-only banner (no text)</span>
                            @endif
                        </td>
                        <td>
                            @if($banner->btn_text)
                                <span class="badge bg-secondary text-white py-1 px-2.5 rounded-pill" style="font-size: 11px;">
                                    {{ $banner->btn_text }}
                                </span>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ $banner->link_url }}" target="_blank" class="small font-monospace text-info text-decoration-none d-inline-flex align-items-center gap-1.5" title="Open linking URL in new tab">
                                <i class="fas fa-link text-warning"></i>
                                <span class="text-truncate" style="max-width: 220px;">{{ $banner->btn_link ?: '/' }}</span>
                                <i class="fas fa-external-link-alt text-secondary" style="font-size: 10px;"></i>
                            </a>
                        </td>
                        <td>
                            @if($banner->start_date || $banner->end_date)
                                <div class="small font-monospace text-light" style="font-size: 11px;">
                                    <div><span class="text-info">From:</span> {{ $banner->start_date ? $banner->start_date->format('d M Y') : 'Any' }}</div>
                                    <div><span class="text-warning">To:</span> {{ $banner->end_date ? $banner->end_date->format('d M Y') : 'Any' }}</div>
                                </div>
                            @else
                                <span class="text-muted small">Always</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <span class="badge bg-dark border border-secondary text-light font-monospace py-1 px-2" style="font-size: 11px;">
                                #{{ $banner->order_no }}
                            </span>
                        </td>
                        <td class="text-center">
                            <!-- Toggle Status Form -->
                            <form action="{{ route('home-banners.toggle-status', $banner->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm py-1 px-2.5 rounded-pill fw-bold border-0 shadow-sm {{ $banner->status ? 'btn-success text-white' : 'btn-danger text-white' }}" style="font-size: 11px;" title="Click to {{ $banner->status ? 'Deactivate' : 'Activate' }}">
                                    <i class="fas {{ $banner->status ? 'fa-check' : 'fa-ban' }} me-1"></i>
                                    {{ $banner->status ? 'Active' : 'Inactive' }}
                                </button>
                            </form>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1 align-items-center justify-content-end">
                                <!-- Edit -->
                                <a href="{{ route('home-banners.edit', $banner->id) }}" class="btn btn-sm btn-outline-light py-1 px-2 rounded-2" title="Edit Banner">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <!-- Delete -->
                                <form action="{{ route('home-banners.destroy', $banner->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this hero banner?');" class="d-inline m-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2 rounded-2" title="Delete">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="fas fa-images fs-1 mb-3 opacity-30 d-block" style="color: #64748b;"></i>
                            <h6 class="fw-bold text-white">No Home Banners Found</h6>
                            <p class="small mb-3" style="color: #94a3b8;">Create dynamic hero banners to engage visitors with targeted campaigns and linking URLs.</p>
                            <a href="{{ route('home-banners.create') }}" class="btn btn-warning btn-sm text-dark fw-bold">
                                <i class="fas fa-plus-circle me-1"></i> Add First Banner
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($banners->hasPages())
        <div class="p-3 border-top border-secondary border-opacity-25 d-flex justify-content-between align-items-center">
            <span class="small" style="color: #94a3b8;">Showing {{ $banners->firstItem() }} to {{ $banners->lastItem() }} of {{ $banners->total() }} banners</span>
            <div>{{ $banners->links('pagination::bootstrap-5') }}</div>
        </div>
        @endif
    </div>

</div>
@endsection
