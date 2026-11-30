@extends('coaching_admin.layout')

@section('title', 'Studio Gallery')

@section('content')
<div class="pb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-white mb-1"><i class="fas fa-images text-teal-400 me-2"></i> Studio Gallery Showcase</h4>
            <p class="text-secondary small mb-0">High-resolution visual showcase photos for {{ $coaching->coaching_name }}.</p>
        </div>
        <a href="{{ route('commando-galleries.create', ['coaching_id' => $coaching->id]) }}" class="btn btn-teal btn-sm px-3">
            <i class="fas fa-plus me-1.5"></i> Add Gallery Item
        </a>
    </div>

    <div class="row g-3">
        @forelse($galleries as $gal)
        <div class="col-6 col-md-4 col-xl-3">
            <div class="card-custom overflow-hidden h-100 d-flex flex-column">
                <div class="position-relative overflow-hidden">
                    <div class="ratio ratio-4x3">
                        <img src="{{ $gal->image_url }}" class="w-100 h-100" style="object-fit: cover; transition: transform 0.3s ease;" alt="{{ $gal->title }}" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1555597673-b21d5c935865?auto=format&fit=crop&w=400&q=80';">
                    </div>
                    <span class="position-absolute top-0 end-0 m-2 badge {{ $gal->status ? 'bg-success text-white' : 'bg-secondary text-white' }} shadow-sm" style="z-index: 2; font-size: 11px; padding: 4px 8px; font-weight: 600;">
                        <i class="fas {{ $gal->status ? 'fa-check' : 'fa-times' }} me-1" style="font-size: 9px;"></i>{{ $gal->status ? 'Active' : 'Inactive' }}
                    </span>
                </div>
                <div class="p-3 d-flex flex-column justify-content-between flex-grow-1">
                    <div>
                        <h6 class="fw-bold text-white mb-1 text-truncate" title="{{ $gal->title }}">{{ $gal->title }}</h6>
                        <span class="badge bg-dark border border-secondary text-info text-capitalize mb-2" style="font-size: 10px;">
                            {{ $gal->category ?? 'Studio' }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center pt-2 border-top border-white border-opacity-10 mt-2">
                        <small class="text-muted" style="font-size: 11px;">Order: #{{ $gal->order_no }}</small>
                        <a href="{{ route('commando-galleries.edit', $gal->id) }}" class="btn btn-outline-light btn-sm py-1 px-2.5 rounded-2" style="font-size: 11px;">
                            <i class="fas fa-edit me-1"></i> Edit
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card-custom p-5 text-center text-muted">
                <i class="fas fa-images fs-2 mb-2 d-block opacity-40"></i>
                No gallery showcase items added yet.
            </div>
        </div>
        @endforelse
    </div>
</div>
@endsection
