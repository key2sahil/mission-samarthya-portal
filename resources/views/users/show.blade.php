@extends('layouts.app')
@section('title', $user->name)

@section('content')
<div class="page-header">
    <div>
        <h1><i class="bi bi-person me-2"></i>{{ $user->name }}</h1>
        <p><a href="{{ route('users.index') }}" class="text-muted">User Management</a> / Details</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('users.edit', $user) }}" class="btn-primary-custom">
            <i class="bi bi-pencil"></i> Edit
        </a>
        @if((int) $user->id !== (int) auth()->id() && auth()->user()->isDistrictAdmin())
            <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return handleUserSelfCheck(event, {{ $user->id }}, 'Are you sure you want to permanently delete this user? Once deleted, this record cannot be retrieved back.', this)">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger">
                    <i class="bi bi-trash"></i> Delete Permanently
                </button>
            </form>
        @endif
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="rounded-circle bg-primary d-inline-flex align-items-center justify-content-center mb-3"
                    style="width:80px;height:80px;">
                    <i class="bi bi-person-fill text-white fs-1"></i>
                </div>
                <h5 class="mb-1">{{ $user->name }}</h5>
                <p class="text-muted small mb-2"><code>{{ $user->username }}</code></p>
                <span class="badge {{ $user->isDistrictAdmin() ? 'bg-primary' : 'bg-info text-dark' }} badge-status me-1">{{ $user->getRoleLabel() }}</span>
                <span class="badge {{ $user->status === 'active' ? 'bg-success' : 'bg-secondary' }} badge-status">{{ ucfirst($user->status) }}</span>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><h6 class="mb-0">Account Information</h6></div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr><th width="35%" class="text-muted small">Email</th><td>{{ $user->email ?? '—' }}</td></tr>
                    <tr><th class="text-muted small">Mobile</th><td>{{ $user->mobile ?? '—' }}</td></tr>
                    <tr><th class="text-muted small">Assigned Center</th><td>{{ $user->center?->center_name ?? '—' }}</td></tr>
                    <tr><th class="text-muted small">Profile Complete</th>
                        <td><span class="badge {{ $user->profile_completed ? 'bg-success' : 'bg-warning text-dark' }}">{{ $user->profile_completed ? 'Yes' : 'No' }}</span></td>
                    </tr>
                    <tr><th class="text-muted small">Must Change Password</th>
                        <td><span class="badge {{ $user->must_change_password ? 'bg-warning text-dark' : 'bg-success' }}">{{ $user->must_change_password ? 'Yes' : 'No' }}</span></td>
                    </tr>
                    <tr><th class="text-muted small">Last Login</th><td>{{ $user->last_login_at?->format('d M Y H:i') ?? 'Never' }}</td></tr>
                    <tr><th class="text-muted small">Created On</th><td>{{ $user->created_at->format('d M Y') }}</td></tr>
                </table>
            </div>
        </div>

        @if($user->isCenterCoordinator() && $user->coordinatorProfile)
        <div class="card mt-3">
            <div class="card-header"><h6 class="mb-0">Coordinator Profile</h6></div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr><th width="35%" class="text-muted small">Full Name</th><td>{{ $user->coordinatorProfile->full_name ?? '—' }}</td></tr>
                    <tr><th class="text-muted small">Designation</th><td>{{ $user->coordinatorProfile->designation ?? '—' }}</td></tr>
                    <tr><th class="text-muted small">Mobile</th><td>{{ $user->coordinatorProfile->mobile ?? '—' }}</td></tr>
                    <tr><th class="text-muted small">Email</th><td>{{ $user->coordinatorProfile->email ?? '—' }}</td></tr>
                    <tr><th class="text-muted small">Address</th><td>{{ $user->coordinatorProfile->address ?? '—' }}</td></tr>
                </table>
            </div>
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    function handleUserSelfCheck(event, targetUserId, confirmMessage, formElement) {
        if (Number(targetUserId) === {{ (int) auth()->id() }}) {
            event.preventDefault();
            Swal.fire({
                title: 'Action Not Allowed',
                text: 'You cannot activate, deactivate, or delete your own account.',
                icon: 'error',
                confirmButtonColor: '#002050'
            });
            return false;
        }
        confirmSwal(event, confirmMessage, formElement);
        return false;
    }
</script>
@endpush
@endsection
