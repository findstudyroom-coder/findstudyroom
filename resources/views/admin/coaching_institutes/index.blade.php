@extends('admin.master')

@section('content')
<div class="container-fluid py-4" data-bs-theme="dark">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold text-white mb-1">
                <i class="fas fa-university text-info me-2"></i> Coaching Institutes (Academic Portal)
            </h3>
            <p class="small mb-0" style="color: #94a3b8;">
                Separated dynamic management for academic coaching institute pages (<code>/coaching-institue</code> &amp; <code>/coaching-institute/{slug}</code>).
            </p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('coaching-institutes.enquiries') }}" class="btn btn-outline-info btn-sm fw-bold px-3">
                <i class="fas fa-inbox me-1"></i> Enquiries ({{ number_format($stats['enquiries']) }})
            </a>
            <a href="{{ route('coaching-institutes.reviews') }}" class="btn btn-outline-light btn-sm fw-bold px-3">
                <i class="fas fa-star text-warning me-1"></i> Student Reviews
            </a>
            <a href="{{ route('coaching-institutes.create') }}" class="btn btn-warning btn-sm fw-bold text-dark px-3">
                <i class="fas fa-plus-circle me-1"></i> Add Coaching Institute
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success bg-success bg-opacity-25 border-success text-white alert-dismissible fade show mb-4">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card bg-dark border-secondary p-3">
                <div class="small fw-semibold" style="color: #94a3b8;">Total Institutes</div>
                <div class="h3 fw-bold text-white mt-1 mb-0">{{ number_format($stats['total']) }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card bg-dark border-success border-opacity-50 p-3">
                <div class="small fw-semibold text-success">Active Public Pages</div>
                <div class="h3 fw-bold text-success mt-1 mb-0">{{ number_format($stats['active']) }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card bg-dark border-info border-opacity-50 p-3">
                <div class="small fw-semibold text-info">Total Enquiries</div>
                <div class="h3 fw-bold text-info mt-1 mb-0">{{ number_format($stats['enquiries']) }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card bg-dark border-warning border-opacity-50 p-3">
                <div class="small fw-semibold text-warning">New Unread Leads</div>
                <div class="h3 fw-bold text-warning mt-1 mb-0">{{ number_format($stats['new_enquiries']) }}</div>
            </div>
        </div>
    </div>

    <div class="card bg-dark border-secondary p-3 mb-4">
        <form method="GET" action="{{ route('coaching-institutes.index') }}" class="row g-2 align-items-center">
            <div class="col-md-6">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Search institute name, city, or slug...">
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select form-select-sm bg-dark border-secondary text-white">
                    <option value="">All Statuses</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-warning btn-sm fw-bold flex-grow-1">Filter</button>
                @if(request()->anyFilled(['search', 'status']))
                    <a href="{{ route('coaching-institutes.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="card bg-dark border-secondary overflow-hidden">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Institute</th>
                        <th>City &amp; Exams</th>
                        <th>Courses / Faculty</th>
                        <th>Rating &amp; Leads</th>
                        <th>Schedule Window</th>
                        <th class="text-center">Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($institutes as $inst)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $inst->logo_url }}" alt="{{ $inst->name }}" class="rounded-3 border border-secondary" style="width: 46px; height: 46px; object-fit: cover;">
                                <div>
                                    <div class="fw-bold text-white">
                                        {{ $inst->name }}
                                        @if($inst->is_featured)
                                            <span class="badge bg-warning text-dark ms-1" style="font-size: 10px;">Default (/coaching-institue)</span>
                                        @endif
                                    </div>
                                    <div class="font-monospace small text-info" style="font-size: 11px;">/coaching-institute/{{ $inst->slug }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="text-white small fw-semibold">{{ collect([$inst->city, $inst->state])->filter()->implode(', ') }}</div>
                            <div class="small text-secondary">{{ collect($inst->exam_tags ?? [])->take(3)->implode(', ') }}</div>
                        </td>
                        <td>
                            <span class="badge bg-primary bg-opacity-25 border border-primary text-info">{{ count($inst->courses ?? []) }} Courses</span>
                            <span class="badge bg-secondary ms-1">{{ count($inst->faculty ?? []) }} Faculty</span>
                        </td>
                        <td>
                            <a href="{{ route('coaching-institutes.reviews', ['institute_id' => $inst->id]) }}" class="d-block small text-warning fw-bold text-decoration-none" title="Manage Student Reviews">
                                {{ number_format($inst->rating, 1) }} ★ ({{ $inst->review_count }})
                            </a>
                            <a href="{{ route('coaching-institutes.enquiries', ['institute_id' => $inst->id]) }}" class="small text-info text-decoration-none">
                                {{ $inst->enquiries_count }} Enquiries
                            </a>
                        </td>
                        <td class="small font-monospace" style="font-size: 11px;">
                            @if($inst->start_date || $inst->end_date)
                                <div>From: {{ $inst->start_date?->format('d M Y') ?? 'Any' }}</div>
                                <div>To: {{ $inst->end_date?->format('d M Y') ?? 'Any' }}</div>
                            @else
                                <span style="color: #94a3b8;">Always</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <form method="POST" action="{{ route('coaching-institutes.toggle-status', $inst->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-sm {{ $inst->status ? 'btn-outline-success' : 'btn-outline-danger' }} rounded-pill px-3" style="font-size: 11px;">
                                    {{ $inst->status ? 'Active' : 'Inactive' }}
                                </button>
                            </form>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('coaching-institute.show', $inst->slug) }}" target="_blank" class="btn btn-sm btn-outline-info" title="View Live Page">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                                <a href="{{ route('coaching-institutes.edit', $inst->id) }}" class="btn btn-sm btn-outline-warning" title="Edit Institute">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="{{ route('coaching-institutes.destroy', $inst->id) }}" onsubmit="return confirm('Delete {{ addslashes($inst->name) }} and its enquiries?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-secondary">No Coaching Institutes found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($institutes->hasPages())
            <div class="card-footer bg-dark border-secondary">{{ $institutes->links() }}</div>
        @endif
    </div>
</div>
@endsection

