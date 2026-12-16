@extends('admin.master')

@section('content')
<div class="container-fluid py-4" data-bs-theme="dark">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold text-white mb-1"><i class="fas fa-inbox text-info me-2"></i> Coaching Institute Enquiries</h3>
            <p class="small mb-0" style="color: #94a3b8;">Student enquiries submitted via the sidebar, modal, and compare popup on separated coaching pages.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('coaching-institutes.enquiries.export', request()->all()) }}" class="btn btn-outline-success btn-sm fw-bold">
                <i class="fas fa-file-csv me-1"></i> Export CSV
            </a>
            <a href="{{ route('coaching-institutes.index') }}" class="btn btn-outline-light btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Back to Institutes
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success bg-success bg-opacity-25 border-success text-white alert-dismissible fade show mb-4">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card bg-dark border-secondary p-3 mb-4">
        <form method="GET" action="{{ route('coaching-institutes.enquiries') }}" class="row g-2 align-items-center">
            <div class="col-md-4">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Student name, phone, course...">
            </div>
            <div class="col-md-3">
                <select name="institute_id" class="form-select form-select-sm bg-dark border-secondary text-white">
                    <option value="">All Institutes</option>
                    @foreach($institutes as $inst)
                        <option value="{{ $inst->id }}" {{ (string) request('institute_id') === (string) $inst->id ? 'selected' : '' }}>{{ $inst->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm bg-dark border-secondary text-white">
                    <option value="">All Statuses</option>
                    @foreach(\App\Models\CoachingInstituteEnquiry::STATUSES as $st)
                        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-warning btn-sm fw-bold flex-grow-1">Filter</button>
                @if(request()->anyFilled(['search', 'institute_id', 'status']))
                    <a href="{{ route('coaching-institutes.enquiries') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="card bg-dark border-secondary overflow-hidden">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Student &amp; Phone</th>
                        <th>Institute</th>
                        <th>Course &amp; Mode</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($enquiries as $row)
                    <tr>
                        <td class="small font-monospace">#{{ $row->id }}</td>
                        <td>
                            <div class="fw-bold text-white">{{ $row->student_name }}</div>
                            <div class="small text-info">{{ $row->phone }}</div>
                        </td>
                        <td class="small text-white">{{ $row->institute->name ?? '-' }}</td>
                        <td class="small">
                            <div class="text-white">{{ $row->interested_course ?: 'General' }}</div>
                            <span class="badge bg-secondary" style="font-size: 10px;">{{ $row->learning_mode }}</span>
                        </td>
                        <td class="small text-secondary" style="max-width: 240px;">
                            <div>{{ $row->message ?: '—' }}</div>
                            @if(!empty($row->custom_answers) && is_array($row->custom_answers))
                                <div class="mt-1 d-flex flex-wrap gap-1">
                                    @foreach($row->custom_answers as $k => $v)
                                        <span class="badge bg-info bg-opacity-25 text-info border border-info border-opacity-25" style="font-size: 10px;">
                                            {{ \Illuminate\Support\Str::headline($k) }}: {{ $v }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </td>
                        <td class="small text-secondary">{{ $row->created_at?->format('d M Y, h:i A') }}</td>
                        <td>
                            <form method="POST" action="{{ route('coaching-institutes.enquiries.status', $row->id) }}">
                                @csrf
                                <select name="status" class="form-select form-select-sm bg-dark border-secondary text-white" onchange="this.form.submit()">
                                    @foreach(\App\Models\CoachingInstituteEnquiry::STATUSES as $st)
                                        <option value="{{ $st }}" {{ $row->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('coaching-institutes.enquiries.destroy', $row->id) }}" onsubmit="return confirm('Delete this enquiry?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-5 text-secondary">No enquiries found yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($enquiries->hasPages())
            <div class="card-footer bg-dark border-secondary">{{ $enquiries->links() }}</div>
        @endif
    </div>
</div>
@endsection

