@extends('admin.master')

@section('content')
<div class="container-fluid py-4" data-bs-theme="dark">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold text-white mb-1"><i class="fas fa-star text-warning me-2"></i> Coaching Institute Student Reviews</h3>
            <p class="small mb-0" style="color: #94a3b8;">Create, edit, verify, publish/hide, or delete student reviews across all academic coaching institute pages.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('coaching-institutes.index') }}" class="btn btn-outline-light btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Back to Institutes
            </a>
            <button type="button" class="btn btn-warning btn-sm fw-bold text-dark px-3" onclick="openCreateReviewModal()">
                <i class="fas fa-plus-circle me-1"></i> Add Student Review
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success bg-success bg-opacity-25 border-success text-white alert-dismissible fade show mb-4">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger bg-danger bg-opacity-25 border-danger text-white alert-dismissible fade show mb-4">
            <div class="fw-bold mb-1"><i class="fas fa-exclamation-triangle me-1"></i> Please fix the review form errors:</div>
            <ul class="mb-0 small">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Stats Summary -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card bg-dark border-secondary p-3">
                <div class="small fw-semibold" style="color: #94a3b8;">Matching Reviews</div>
                <div class="h3 fw-bold text-white mt-1 mb-0">{{ number_format($stats['total']) }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card bg-dark border-success border-opacity-50 p-3">
                <div class="small fw-semibold text-success">Visible Publicly</div>
                <div class="h3 fw-bold text-success mt-1 mb-0">{{ number_format($stats['visible']) }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card bg-dark border-info border-opacity-50 p-3">
                <div class="small fw-semibold text-info">Verified Students</div>
                <div class="h3 fw-bold text-info mt-1 mb-0">{{ number_format($stats['verified']) }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card bg-dark border-warning border-opacity-50 p-3">
                <div class="small fw-semibold text-warning">Average Rating</div>
                <div class="h3 fw-bold text-warning mt-1 mb-0">{{ number_format($stats['avg_rating'], 1) }} ★</div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card bg-dark border-secondary p-3 mb-4">
        <form method="GET" action="{{ route('coaching-institutes.reviews') }}" class="row g-2 align-items-center">
            <div class="col-md-3">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Search student, batch, review...">
            </div>
            <div class="col-md-3">
                <select name="institute_id" class="form-select form-select-sm bg-dark border-secondary text-white">
                    <option value="">All Institutes</option>
                    @foreach($institutes as $inst)
                        <option value="{{ $inst->id }}" {{ (string) request('institute_id') === (string) $inst->id ? 'selected' : '' }}>{{ $inst->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm bg-dark border-secondary text-white">
                    <option value="">All Visibility</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Visible</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Hidden</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="verified" class="form-select form-select-sm bg-dark border-secondary text-white">
                    <option value="">All Verification</option>
                    <option value="1" {{ request('verified') === '1' ? 'selected' : '' }}>Verified Only</option>
                    <option value="0" {{ request('verified') === '0' ? 'selected' : '' }}>Unverified Only</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-warning btn-sm fw-bold flex-grow-1">Filter</button>
                @if(request()->anyFilled(['search', 'institute_id', 'status', 'verified']))
                    <a href="{{ route('coaching-institutes.reviews') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Reviews Table -->
    <div class="card bg-dark border-secondary overflow-hidden">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Student &amp; Batch</th>
                        <th>Institute</th>
                        <th>Rating</th>
                        <th>Review</th>
                        <th class="text-center">Verified</th>
                        <th class="text-center">Visibility</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $rev)
                    @php
                        $revPayload = [
                            'id' => $rev->id,
                            'coaching_institute_id' => $rev->coaching_institute_id,
                            'student_name' => $rev->student_name,
                            'batch_label' => $rev->batch_label,
                            'review_date_label' => $rev->review_date_label,
                            'rating' => number_format($rev->rating, 1, '.', ''),
                            'comment' => $rev->comment,
                            'is_verified' => (bool) $rev->is_verified,
                            'status' => (bool) $rev->status,
                        ];
                    @endphp
                    <tr>
                        <td>
                            <div class="fw-bold text-white">{{ $rev->student_name }}</div>
                            <div class="small text-secondary">{{ $rev->batch_label ?: 'Student Review' }}{{ $rev->review_date_label ? ' • ' . $rev->review_date_label : '' }}</div>
                        </td>
                        <td class="small">
                            @if($rev->institute)
                                <a href="{{ route('coaching-institute.show', $rev->institute->slug) }}" target="_blank" class="text-info text-decoration-none">
                                    {{ $rev->institute->name }}
                                </a>
                            @else
                                <span class="text-secondary">-</span>
                            @endif
                        </td>
                        <td><span class="badge bg-warning text-dark">{{ number_format($rev->rating, 1) }} ★</span></td>
                        <td class="small text-light" style="max-width: 360px;">{{ \Illuminate\Support\Str::limit($rev->comment, 160) }}</td>
                        <td class="text-center">
                            <form method="POST" action="{{ route('coaching-institutes.reviews.toggle-verified', $rev->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-sm {{ $rev->is_verified ? 'btn-outline-info' : 'btn-outline-secondary' }} rounded-pill px-3" style="font-size: 11px;">
                                    {{ $rev->is_verified ? 'Verified' : 'Unverified' }}
                                </button>
                            </form>
                        </td>
                        <td class="text-center">
                            <form method="POST" action="{{ route('coaching-institutes.reviews.toggle', $rev->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-sm {{ $rev->status ? 'btn-outline-success' : 'btn-outline-danger' }} rounded-pill px-3" style="font-size: 11px;">
                                    {{ $rev->status ? 'Visible' : 'Hidden' }}
                                </button>
                            </form>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <button type="button" class="btn btn-sm btn-outline-warning" title="Edit Review" onclick='openEditReviewModal(@json($revPayload))'>
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form method="POST" action="{{ route('coaching-institutes.reviews.destroy', $rev->id) }}" onsubmit="return confirm('Delete this review?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Review"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-5 text-secondary">No student reviews found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($reviews->hasPages())
            <div class="card-footer bg-dark border-secondary">{{ $reviews->links() }}</div>
        @endif
    </div>
</div>

<!-- Shared Create / Edit Student Review Modal -->
<div class="modal fade" id="reviewModal" tabindex="-1" aria-hidden="true" data-bs-theme="dark">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-dark border-secondary text-white">
            <form id="reviewCrudForm" method="POST" action="{{ route('coaching-institutes.reviews.store') }}">
                @csrf
                <input type="hidden" name="_method" id="revMethodInput" value="POST">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title fw-bold text-warning" id="reviewModalTitle">
                        <i class="fas fa-star me-2"></i>Add Student Review
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small text-white">Coaching Institute <span class="text-danger">*</span></label>
                            <select name="coaching_institute_id" id="revInstituteId" required class="form-select bg-dark border-secondary text-white">
                                <option value="">Select Institute...</option>
                                @foreach($institutes as $inst)
                                    <option value="{{ $inst->id }}">{{ $inst->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-white">Student Name <span class="text-danger">*</span></label>
                            <input type="text" name="student_name" id="revStudentName" required maxlength="120" class="form-control bg-dark border-secondary text-white" placeholder="e.g. Karanveer Singh">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small text-white">Course / Batch Label</label>
                            <input type="text" name="batch_label" id="revBatchLabel" maxlength="120" class="form-control bg-dark border-secondary text-white" placeholder="e.g. RPSC RAS Foundation">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-white">Review Date Label</label>
                            <input type="text" name="review_date_label" id="revDateLabel" maxlength="60" class="form-control bg-dark border-secondary text-white" placeholder="e.g. {{ now()->format('d M Y') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small text-white">Rating (1.0 – 5.0) <span class="text-danger">*</span></label>
                            <select name="rating" id="revRating" required class="form-select bg-dark border-secondary text-white">
                                <option value="5.0">5.0 ★</option>
                                <option value="4.5">4.5 ★</option>
                                <option value="4.0">4.0 ★</option>
                                <option value="3.5">3.5 ★</option>
                                <option value="3.0">3.0 ★</option>
                                <option value="2.5">2.5 ★</option>
                                <option value="2.0">2.0 ★</option>
                                <option value="1.5">1.5 ★</option>
                                <option value="1.0">1.0 ★</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small text-white">Review Comment <span class="text-danger">*</span></label>
                            <textarea name="comment" id="revComment" rows="3" required maxlength="2000" class="form-control bg-dark border-secondary text-white" placeholder="Student feedback about classes, mentorship, mock tests, and facilities..."></textarea>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_verified" id="revVerified" value="1" checked>
                                <label class="form-check-label small text-info fw-semibold" for="revVerified">Show "Verified Student" Badge</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="status" id="revStatus" value="1" checked>
                                <label class="form-check-label small text-success fw-semibold" for="revStatus">Visible on Public Profile</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning btn-sm fw-bold text-dark px-4" id="reviewModalSubmitBtn">Save Review</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const reviewStoreUrl = "{{ route('coaching-institutes.reviews.store') }}";
    const reviewUpdateBaseUrl = "{{ url('/admin/coaching-institutes-reviews') }}";
    const defaultFilterInstituteId = "{{ request('institute_id') }}";
    const defaultReviewDate = "{{ now()->format('d M Y') }}";

    function getReviewModal() {
        return bootstrap.Modal.getOrCreateInstance(document.getElementById('reviewModal'));
    }

    function openCreateReviewModal() {
        document.getElementById('reviewModalTitle').innerHTML = '<i class="fas fa-star me-2"></i>Add Student Review';
        document.getElementById('reviewModalSubmitBtn').textContent = 'Save Review';
        document.getElementById('reviewCrudForm').action = reviewStoreUrl;
        document.getElementById('revMethodInput').value = 'POST';
        document.getElementById('revInstituteId').value = defaultFilterInstituteId || '';
        document.getElementById('revStudentName').value = '';
        document.getElementById('revBatchLabel').value = '';
        document.getElementById('revDateLabel').value = defaultReviewDate;
        document.getElementById('revRating').value = '5.0';
        document.getElementById('revComment').value = '';
        document.getElementById('revVerified').checked = true;
        document.getElementById('revStatus').checked = true;
        getReviewModal().show();
    }

    function openEditReviewModal(rev) {
        document.getElementById('reviewModalTitle').innerHTML = '<i class="fas fa-edit me-2"></i>Edit Student Review';
        document.getElementById('reviewModalSubmitBtn').textContent = 'Update Review';
        document.getElementById('reviewCrudForm').action = reviewUpdateBaseUrl + '/' + rev.id;
        document.getElementById('revMethodInput').value = 'PUT';
        document.getElementById('revInstituteId').value = String(rev.coaching_institute_id || '');
        document.getElementById('revStudentName').value = rev.student_name || '';
        document.getElementById('revBatchLabel').value = rev.batch_label || '';
        document.getElementById('revDateLabel').value = rev.review_date_label || defaultReviewDate;
        document.getElementById('revRating').value = rev.rating || '5.0';
        document.getElementById('revComment').value = rev.comment || '';
        document.getElementById('revVerified').checked = !!rev.is_verified;
        document.getElementById('revStatus').checked = !!rev.status;
        getReviewModal().show();
    }
</script>
@endsection
