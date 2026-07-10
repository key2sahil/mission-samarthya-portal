@extends('layouts.app')
@section('title', 'User Management')

@section('content')
<div class="page-header">
    <div>
        <h1><i class="bi bi-people me-2"></i>User Management</h1>
        <p>Manage District Admin and Center Coordinator accounts</p>
    </div>
    <a href="{{ route('users.create') }}" class="btn-primary-custom">
        <i class="bi bi-plus-lg"></i> Create User
    </a>
</div>

{{-- Filters --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-sm-4">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by name or username..." value="{{ request('search') }}">
            </div>
            <div class="col-6 col-sm-3">
                <select name="role" class="form-select form-select-sm">
                    <option value="">All Roles</option>
                    <option value="district_admin" {{ request('role') === 'district_admin' ? 'selected' : '' }}>District Admin</option>
                    <option value="center_coordinator" {{ request('role') === 'center_coordinator' ? 'selected' : '' }}>Center Coordinator</option>
                </select>
            </div>
            <div class="col-6 col-sm-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-12 col-sm-3">
                <button type="submit" class="btn btn-sm btn-primary me-1">Filter</button>
                <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-secondary">Clear</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Center</th>
                        <th>Status</th>
                        <th>Last Login</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td class="text-muted">{{ $users->firstItem() + $loop->index }}</td>
                        <td>
                            <a href="{{ route('users.show', $user) }}" class="text-primary fw-500">{{ $user->name }}</a>
                        </td>
                        <td><code>{{ $user->username }}</code></td>
                        <td>
                            <span class="badge {{ $user->isDistrictAdmin() ? 'bg-primary' : 'bg-info text-dark' }} badge-status">
                                {{ $user->getRoleLabel() }}
                            </span>
                        </td>
                        <td>{{ $user->center?->center_name ?? '—' }}</td>
                        <td>
                            <span class="badge {{ $user->status === 'active' ? 'bg-success' : 'bg-secondary' }} badge-status">
                                {{ ucfirst($user->status) }}
                            </span>
                        </td>
                        <td class="text-muted small">{{ $user->last_login_at?->format('d M Y H:i') ?? 'Never' }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-primary btn-sm-action" title="Edit"><i class="bi bi-pencil"></i></a>

                                @if($user->id !== auth()->id())
                                    @if($user->status === 'active')
                                        <form method="POST" action="{{ route('users.deactivate', $user) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-warning btn-sm-action" title="Deactivate"
                                                onclick="confirmDeactivate(event, this)">
                                                <i class="bi bi-pause-circle"></i>
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('users.activate', $user) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-success btn-sm-action" title="Activate">
                                                <i class="bi bi-play-circle"></i>
                                            </button>
                                        </form>
                                    @endif
                                @endif

                                <button class="btn btn-sm btn-outline-secondary btn-sm-action" title="Reset Password"
                                    data-bs-toggle="modal" data-bs-target="#resetPwdModal{{ $user->id }}">
                                    <i class="bi bi-key"></i>
                                </button>
                            </div>

                            {{-- Reset Password Modal --}}
                            <div class="modal fade" id="resetPwdModal{{ $user->id }}" tabindex="-1">
                                <div class="modal-dialog modal-sm">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h6 class="modal-title">Reset Password</h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form method="POST" action="{{ route('users.reset-password', $user) }}"
                                            id="resetPwdForm{{ $user->id }}"
                                            onsubmit="return validateResetPassword(event, {{ $user->id }})">
                                            @csrf
                                            <div class="modal-body">
                                                <p class="small text-muted mb-2">Setting new password for <strong>{{ $user->name }}</strong></p>
                                                <div class="mb-2">
                                                    <div class="input-group input-group-sm">
                                                        <input type="password" id="newPwd{{ $user->id }}" name="new_password" class="form-control" placeholder="New Password (min 8 chars)" required>
                                                        <button class="btn btn-outline-secondary" type="button" onclick="toggleAppPassword(this)"><i class="bi bi-eye"></i></button>
                                                    </div>
                                                </div>
                                                <div class="mb-1">
                                                    <div class="input-group input-group-sm">
                                                        <input type="password" id="newPwdConfirm{{ $user->id }}" name="new_password_confirmation" class="form-control" placeholder="Confirm Password" required>
                                                        <button class="btn btn-outline-secondary" type="button" onclick="toggleAppPassword(this)"><i class="bi bi-eye"></i></button>
                                                    </div>
                                                </div>
                                                <div id="pwdError{{ $user->id }}" class="text-danger small mt-1" style="display:none"></div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-sm btn-primary">Reset</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-4 text-muted">No users found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($users->hasPages())
    <div class="card-body border-top">
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
function validateResetPassword(e, id) {
    const pwd     = document.getElementById('newPwd' + id).value;
    const confirm = document.getElementById('newPwdConfirm' + id).value;
    const errEl   = document.getElementById('pwdError' + id);
    const ALLOWED_SPECIAL = /[@#!$%&*_\-\.]/;
    const ALLOWED_CHARS   = /^[a-zA-Z0-9@#!$%&*_\-\.]+$/;

    let msg = '';
    if (pwd.length < 8)                  msg = 'At least 8 characters required.';
    else if (pwd.length > 64)            msg = 'Maximum 64 characters allowed.';
    else if (!/[A-Z]/.test(pwd))         msg = 'Must contain at least 1 uppercase letter (A–Z).';
    else if (!/[a-z]/.test(pwd))         msg = 'Must contain at least 1 lowercase letter (a–z).';
    else if (!/[0-9]/.test(pwd))         msg = 'Must contain at least 1 number (0–9).';
    else if (!ALLOWED_SPECIAL.test(pwd)) msg = 'Must contain at least 1 special character: @ # ! $ % & * _ - .';
    else if (!ALLOWED_CHARS.test(pwd))   msg = 'Only letters, numbers and @ # ! $ % & * _ - . are allowed.';
    else if (pwd !== confirm)            msg = 'Passwords do not match. Please re-enter.';

    if (msg) {
        e.preventDefault();
        errEl.textContent = msg;
        errEl.style.display = 'block';
        return false;
    }
    errEl.style.display = 'none';
    return true;
}

function confirmDeactivate(e, btn) {
    e.preventDefault();
    const form = btn.closest('form');
    Swal.fire({
        title: 'Deactivate User?',
        text: 'The user will lose access to the portal immediately.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, Deactivate'
    }).then((result) => {
        if (result.isConfirmed) form.submit();
    });
}
</script>
@endpush
