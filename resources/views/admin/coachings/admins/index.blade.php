@extends('admin.master')

@section('content')
<style>
    /* TOP NAVIGATION TABS */
    .nav-tabs-dark {
        border-bottom: 2px solid rgba(255, 255, 255, 0.08);
        display: flex;
        flex-wrap: nowrap;
        overflow-x: auto;
        overflow-y: hidden;
        scrollbar-width: none;
        -ms-overflow-style: none;
        white-space: nowrap;
        padding-bottom: 2px;
        gap: 6px;
    }
    .nav-tabs-dark::-webkit-scrollbar {
        display: none;
    }
    .nav-tabs-dark .nav-link {
        color: #94a3b8;
        border: none;
        padding: 9px 18px;
        font-size: 13px;
        font-weight: 600;
        border-radius: 8px 8px 0 0;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: transparent;
    }
    .nav-tabs-dark .nav-link:hover {
        color: #f97316;
        background: rgba(255, 255, 255, 0.05);
    }
    .nav-tabs-dark .nav-link.active {
        color: #ffffff;
        background: #1e293b;
        border-bottom: 3px solid #f97316;
    }

    /* 4 SUMMARY STAT CARDS */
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

    /* DARK TABLE STYLING - FULL CONTRAST */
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
    .admin-index-table tbody tr {
        background-color: #131d32 !important;
        transition: background-color 0.2s ease;
    }
    .admin-index-table tbody tr:hover td {
        background-color: #1a2744 !important;
    }

    /* ACTIONS COLUMN - STRICT NO WRAP & FIXED MIN WIDTH */
    .admin-index-table th.actions-col,
    .admin-index-table td.actions-col {
        white-space: nowrap !important;
        word-break: normal !important;
        width: 195px !important;
        min-width: 195px !important;
        max-width: 195px !important;
        text-align: right !important;
    }
    .action-btn-group {
        display: inline-flex !important;
        flex-direction: row !important;
        flex-wrap: nowrap !important;
        align-items: center !important;
        justify-content: flex-end !important;
        gap: 6px !important;
        white-space: nowrap !important;
    }
    .action-btn-group .btn {
        white-space: nowrap !important;
        flex-shrink: 0 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        line-height: 1.4 !important;
    }

    /* FILTER INPUTS DARK THEME */
    .filter-input-dark {
        background-color: #1e293b !important;
        border: 1px solid #475569 !important;
        color: #ffffff !important;
    }
    .filter-input-dark::placeholder {
        color: #94a3b8 !important;
        opacity: 1 !important;
    }
    .filter-input-dark:focus {
        border-color: #f59e0b !important;
        box-shadow: 0 0 0 0.2rem rgba(245, 158, 11, 0.2) !important;
        color: #ffffff !important;
    }

    /* RESET PASSWORD MODAL STYLES */
    .custom-modal-content {
        background: #111827 !important;
        border: 1px solid rgba(255, 255, 255, 0.16) !important;
        border-radius: 14px !important;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.6) !important;
        overflow: hidden;
    }
    .custom-modal-header {
        background: #0f172a !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
        padding: 16px 20px !important;
    }
    .custom-modal-body {
        background: #111827 !important;
        padding: 20px 24px !important;
    }
    .custom-modal-body input::placeholder {
        color: #94a3b8 !important;
        opacity: 0.9 !important;
    }
    .custom-modal-body input:focus {
        border-color: #f59e0b !important;
        box-shadow: 0 0 0 0.2rem rgba(245, 158, 11, 0.25) !important;
        background: #0f172a !important;
        color: #ffffff !important;
    }
    .custom-modal-footer {
        background: #0f172a !important;
        border-top: 1px solid rgba(255, 255, 255, 0.1) !important;
        padding: 14px 20px !important;
    }

    /* LOGO THUMB */
    .coaching-logo-thumb {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        object-fit: cover;
        background: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
        flex-shrink: 0;
    }
</style>

<div class="container-fluid py-3 px-3 px-md-4">

    <!-- Top Navigation Tabs -->
    <ul class="nav nav-tabs nav-tabs-dark mb-4">
        <li class="nav-item">
            <a class="nav-link" href="{{ route('coachings.index') }}">
                <i class="fas fa-graduation-cap text-warning"></i> All Coachings
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link active" href="{{ route('coachings.admins.index') }}">
                <i class="fas fa-user-shield text-info"></i> Coaching Admins (Logins)
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('coachings.all-leads') }}">
                <i class="fas fa-chart-line text-success"></i> All Coaching Leads &amp; Analytics
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('commando-classes.index') }}">
                <i class="fas fa-fist-raised text-danger"></i> Disciplines
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('commando-instructors.index') }}">
                <i class="fas fa-user-ninja text-warning"></i> Instructors
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('commando-trials.index') }}">
                <i class="fas fa-user-check text-info"></i> Trial Bookings
            </a>
        </li>
    </ul>

    <!-- Header & Action Buttons -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <div class="d-flex align-items-center gap-2">
                <span class="fs-4">🔐</span>
                <h4 class="fw-bold mb-0 text-white">Coaching Institute Admin Accounts</h4>
            </div>
            <p class="small mb-0 mt-1" style="color: #94a3b8;">Manage unique logins, credentials, activation status, and access for each Coaching Institute.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('coachings.admins.create') }}" class="btn btn-warning btn-sm px-3 fw-bold rounded-3 text-dark d-flex align-items-center gap-2 shadow-sm">
                <i class="fas fa-plus-circle"></i>
                <span>Create Coaching Admin</span>
            </a>
            <a href="{{ route('coaching.login') }}" target="_blank" class="btn btn-outline-light btn-sm px-3 rounded-3 d-flex align-items-center gap-2" style="border-color: rgba(255,255,255,0.2);">
                <i class="fas fa-external-link-alt text-teal-400"></i>
                <span>Coaching Login Page</span>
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

    <!-- 4 Summary Stats -->
    <div class="row g-3 mb-4">
        <!-- 1. Total Admins -->
        <div class="col-6 col-md-3">
            <div class="stat-card-custom">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="stat-label-text">Total Admins</span>
                    <div class="stat-icon-badge" style="background: rgba(14, 165, 233, 0.15); color: #38bdf8;">
                        <i class="fas fa-user-shield"></i>
                    </div>
                </div>
                <div class="stat-number-text">{{ number_format($stats['total']) }}</div>
                <div class="small mt-1" style="color: #94a3b8; font-size: 11px;">Created admin accounts</div>
            </div>
        </div>

        <!-- 2. Active Accounts -->
        <div class="col-6 col-md-3">
            <div class="stat-card-custom" style="border-left: 3px solid #22c55e;">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="stat-label-text text-success">Active Accounts</span>
                    <div class="stat-icon-badge" style="background: rgba(34, 197, 94, 0.15); color: #22c55e;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
                <div class="stat-number-text text-success">{{ number_format($stats['active']) }}</div>
                <div class="small mt-1" style="color: #86efac; font-size: 11px;">Allowed portal access</div>
            </div>
        </div>

        <!-- 3. Inactive / Suspended -->
        <div class="col-6 col-md-3">
            <div class="stat-card-custom" style="border-left: 3px solid #ef4444;">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="stat-label-text text-danger">Inactive / Suspended</span>
                    <div class="stat-icon-badge" style="background: rgba(239, 68, 68, 0.15); color: #ef4444;">
                        <i class="fas fa-ban"></i>
                    </div>
                </div>
                <div class="stat-number-text text-danger">{{ number_format($stats['inactive']) }}</div>
                <div class="small mt-1" style="color: #fca5a5; font-size: 11px;">Access currently locked</div>
            </div>
        </div>

        <!-- 4. Registered Coachings -->
        <div class="col-6 col-md-3">
            <div class="stat-card-custom" style="border-left: 3px solid #f59e0b;">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="stat-label-text text-warning">Registered Coachings</span>
                    <div class="stat-icon-badge" style="background: rgba(245, 158, 11, 0.15); color: #f59e0b;">
                        <i class="fas fa-school"></i>
                    </div>
                </div>
                <div class="stat-number-text text-warning">{{ number_format($stats['coachings']) }}</div>
                <div class="small mt-1" style="color: #fde68a; font-size: 11px;">Master institutes</div>
            </div>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="card p-3 mb-4 rounded-3 shadow-sm border-0" style="background: #131d32; border: 1px solid rgba(255, 255, 255, 0.12) !important;">
        <form method="GET" action="{{ route('coachings.admins.index') }}" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text border-0" style="background: #1e293b; color: #94a3b8; border: 1px solid #475569; border-right: none;"><i class="fas fa-search"></i></span>
                    <input type="text" name="search" class="form-control form-control-sm filter-input-dark" style="border-left: none;" placeholder="Search by admin name, email, mobile, coaching name..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-4">
                <select name="coaching_id" class="form-select form-select-sm filter-input-dark">
                    <option value="" style="background: #1e293b; color: #fff;">All Coaching Institutes</option>
                    @foreach($coachings as $c)
                        <option value="{{ $c->id }}" {{ request('coaching_id') == $c->id ? 'selected' : '' }} style="background: #1e293b; color: #fff;">{{ $c->coaching_name }} ({{ $c->city ?? 'No city' }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm filter-input-dark">
                    <option value="" style="background: #1e293b; color: #fff;">All Statuses</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }} style="background: #1e293b; color: #fff;">Active Only</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }} style="background: #1e293b; color: #fff;">Inactive Only</option>
                </select>
            </div>
            <div class="col-md-1 d-flex gap-1">
                <button type="submit" class="btn btn-warning btn-sm w-100 fw-bold shadow-sm" title="Apply Filter"><i class="fas fa-filter"></i></button>
                @if(request()->anyFilled(['search', 'coaching_id', 'status']))
                    <a href="{{ route('coachings.admins.index') }}" class="btn btn-outline-secondary btn-sm" title="Clear Filters"><i class="fas fa-times"></i></a>
                @endif
            </div>
        </form>
    </div>

    <!-- Admins Table Card -->
    <div class="card rounded-3 shadow-sm overflow-hidden border-0" style="background: #131d32; border: 1px solid rgba(255, 255, 255, 0.08) !important;">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle admin-index-table mb-0">
                <thead>
                    <tr>
                        <th style="width: 45px; text-align: center;">#</th>
                        <th style="min-width: 200px;">Coaching Institute</th>
                        <th style="min-width: 220px;">Admin Credentials</th>
                        <th style="min-width: 130px;">Contact Phone</th>
                        <th style="min-width: 120px; text-align: center;">Account Status</th>
                        <th style="min-width: 120px;">Created On</th>
                        <th class="actions-col text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($admins as $admin)
                    <tr>
                        <td class="text-center">
                            <span class="text-secondary fw-bold font-monospace" style="font-size: 12px;">{{ $loop->iteration }}</span>
                        </td>
                        <td>
                            @if($admin->coaching)
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $admin->coaching->logo_url }}" class="coaching-logo-thumb" alt="Logo" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=Coaching&background=f97316&color=fff';">
                                <div class="overflow-hidden">
                                    <div class="fw-bold text-white fs-6 text-truncate" title="{{ $admin->coaching->coaching_name }}">
                                        {{ $admin->coaching->coaching_name }}
                                    </div>
                                    <div class="small mt-0.5" style="color: #94a3b8;">
                                        <i class="fas fa-map-marker-alt text-warning me-1"></i> {{ $admin->coaching->city ?? 'Location N/A' }}
                                    </div>
                                </div>
                            </div>
                            @else
                            <span class="badge bg-danger bg-opacity-25 text-danger border border-danger border-opacity-50">No institute assigned</span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-bold text-info fs-6">
                                <i class="fas fa-user-circle me-1.5"></i> {{ $admin->name }}
                            </div>
                            <div class="small mt-1 d-flex align-items-center gap-1 font-monospace" style="color: #cbd5e1; word-break: break-all;">
                                <i class="fas fa-envelope text-secondary"></i> {{ $admin->email }}
                            </div>
                        </td>
                        <td>
                            @if($admin->mobile)
                            <span class="badge bg-dark border border-secondary text-light font-monospace py-1.5 px-2.5" style="font-size: 12px;">
                                <i class="fas fa-phone-alt text-teal-400 me-1.5"></i>{{ $admin->mobile }}
                            </span>
                            @else
                            <span class="text-secondary small">N/A</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <!-- Toggle Status Form -->
                            <form action="{{ route('coachings.admins.toggle-status', $admin->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm py-1 px-2.5 rounded-pill fw-bold border-0 shadow-sm {{ $admin->status ? 'btn-success text-white' : 'btn-danger text-white' }}" style="font-size: 11px;" title="Click to {{ $admin->status ? 'Deactivate' : 'Activate' }}">
                                    <i class="fas {{ $admin->status ? 'fa-check' : 'fa-ban' }} me-1"></i>
                                    {{ $admin->status ? 'Active' : 'Inactive' }}
                                </button>
                            </form>
                        </td>
                        <td>
                            <div class="small" style="color: #cbd5e1;">{{ $admin->created_at ? $admin->created_at->format('d M, Y') : 'N/A' }}</div>
                            <div class="text-secondary" style="font-size: 10px;">{{ $admin->created_at ? $admin->created_at->diffForHumans() : '' }}</div>
                        </td>
                        <td class="actions-col text-end">
                            <div class="action-btn-group">
                                <!-- Impersonate / Enter Dashboard -->
                                <a href="{{ route('coaching.dashboard', ['coaching_id' => $admin->coaching_id]) }}" target="_blank" class="btn btn-sm btn-info text-dark fw-bold py-1 px-2.5 rounded-2 shadow-sm" style="font-size: 11px;" title="Open and inspect this Coaching Institute's Panel">
                                    <i class="fas fa-sign-in-alt me-1"></i> Panel
                                </a>

                                <!-- Reset Password Modal Button -->
                                <button type="button" class="btn btn-sm btn-outline-warning py-1 px-2 rounded-2" data-bs-toggle="modal" data-bs-target="#resetPassModal{{ $admin->id }}" title="Reset Password">
                                    <i class="fas fa-key"></i>
                                </button>

                                <!-- Edit -->
                                <a href="{{ route('coachings.admins.edit', $admin->id) }}" class="btn btn-sm btn-outline-light py-1 px-2 rounded-2" title="Edit Admin">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <!-- Delete -->
                                <form action="{{ route('coachings.admins.destroy', $admin->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this coaching admin account?');" class="d-inline m-0">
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
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="fas fa-user-shield fs-1 mb-3 opacity-30 d-block" style="color: #64748b;"></i>
                            <h6 class="fw-bold text-white">No Coaching Admins found</h6>
                            <p class="small mb-3" style="color: #94a3b8;">Create dedicated login credentials for your registered coaching institutes.</p>
                            <a href="{{ route('coachings.admins.create') }}" class="btn btn-warning btn-sm text-dark fw-bold">
                                <i class="fas fa-plus-circle me-1"></i> Create First Coaching Admin
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($admins->hasPages())
        <div class="p-3 border-top border-secondary border-opacity-25 d-flex justify-content-between align-items-center">
            <span class="small" style="color: #94a3b8;">Showing {{ $admins->firstItem() }} to {{ $admins->lastItem() }} of {{ $admins->total() }} admins</span>
            <div>{{ $admins->links('pagination::bootstrap-5') }}</div>
        </div>
        @endif
    </div>

</div>

<!-- RESET PASSWORD MODALS (Rendered outside table to prevent CSS clipping & DOM errors) -->
@foreach($admins as $admin)
<div class="modal fade" id="resetPassModal{{ $admin->id }}" tabindex="-1" aria-labelledby="resetPassModalLabel{{ $admin->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content custom-modal-content text-white">
            <div class="modal-header custom-modal-header d-flex align-items-center justify-content-between">
                <h5 class="modal-title fs-6 fw-bold text-white d-flex align-items-center gap-2 mb-0" id="resetPassModalLabel{{ $admin->id }}">
                    <span class="rounded-2 bg-warning bg-opacity-20 text-warning d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                        <i class="fas fa-key"></i>
                    </span>
                    Reset Password
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('coachings.admins.reset-password', $admin->id) }}" method="POST">
                @csrf
                <div class="modal-body custom-modal-body text-start">
                    <div class="p-3 rounded-3 mb-3" style="background: #0b1120; border: 1px solid rgba(255, 255, 255, 0.1);">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <i class="fas fa-user-circle text-info"></i>
                            <span class="fw-bold text-white">{{ $admin->name }}</span>
                        </div>
                        <div class="small text-warning font-monospace mb-1">
                            <i class="fas fa-envelope text-secondary me-1"></i> {{ $admin->email }}
                        </div>
                        <div class="small text-light" style="font-size: 12px;">
                            <i class="fas fa-school text-muted me-1"></i> Coaching: <strong>{{ $admin->coaching->coaching_name ?? 'N/A' }}</strong>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-light mb-1">New Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text" style="background: #334155; border: 1px solid #475569; border-right: none; color: #94a3b8;">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input type="password" name="new_password" class="form-control text-white" style="background: #0f172a; border: 1px solid #475569; border-left: none; padding: 10px 14px; font-size: 14px;" minlength="6" placeholder="Enter new password (min. 6 characters)" required autocomplete="new-password">
                        </div>
                        <div class="form-text" style="color: #94a3b8; font-size: 11px; margin-top: 6px;">
                            <i class="fas fa-info-circle me-1"></i> The coaching admin will immediately use this new password to sign into their panel.
                        </div>
                    </div>
                </div>
                <div class="modal-footer custom-modal-footer d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-secondary btn-sm px-3 py-1.5" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning btn-sm fw-bold px-4 py-1.5 text-dark shadow-sm">
                        <i class="fas fa-check-circle me-1"></i> Update Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection
