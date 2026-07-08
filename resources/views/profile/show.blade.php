@extends('layouts.app')
@section('title', 'My Profile')

@section('content')
<div class="page-header">
    <div>
        <h1><i class="bi bi-person-badge me-2"></i>My Profile</h1>
        <p>Your coordinator profile information</p>
    </div>
    <a href="{{ route('profile.edit') }}" class="btn-primary-custom"><i class="bi bi-pencil"></i> Edit Profile</a>
</div>

<div class="row g-3 justify-content-center">
    <div class="col-lg-4">
        <div class="card text-center">
            <div class="card-body py-4">
                @if($profile?->photograph)
                    <img src="{{ Storage::url($profile->photograph) }}" alt="Photo"
                        class="rounded-circle mb-3" style="width:90px;height:90px;object-fit:cover;">
                @else
                    <div class="rounded-circle bg-primary d-inline-flex align-items-center justify-content-center mb-3"
                        style="width:90px;height:90px;">
                        <i class="bi bi-person-fill text-white" style="font-size:2.5rem;"></i>
                    </div>
                @endif
                <h5 class="mb-1">{{ $profile?->full_name ?? $user->name }}</h5>
                <p class="text-muted small mb-2">{{ $profile?->designation ?? 'Center Coordinator' }}</p>
                @if($user->center)
                    <span class="badge bg-primary badge-status"><i class="bi bi-building me-1"></i>{{ $user->center->center_name }}</span>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header"><h6 class="mb-0">Profile Details</h6></div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr><th class="text-muted small" width="35%">Full Name</th><td>{{ $profile?->full_name ?? '—' }}</td></tr>
                    <tr><th class="text-muted small">Designation</th><td>{{ $profile?->designation ?? '—' }}</td></tr>
                    <tr><th class="text-muted small">Mobile</th><td>{{ $profile?->mobile ?? '—' }}</td></tr>
                    <tr><th class="text-muted small">Email</th><td>{{ $profile?->email ?? '—' }}</td></tr>
                    <tr><th class="text-muted small">Address</th><td>{{ $profile?->address ?? '—' }}</td></tr>
                    <tr><th class="text-muted small">Other Info</th><td>{{ $profile?->other_info ?? '—' }}</td></tr>
                    <tr><th class="text-muted small">Last Updated</th><td>{{ $profile?->updated_at?->format('d M Y H:i') ?? '—' }}</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
