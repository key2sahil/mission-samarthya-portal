@extends('layouts.app')
@section('title', 'Complete Profile')

@section('content')
<div class="page-header">
    <div>
        <h1><i class="bi bi-person-badge me-2"></i>Complete Your Profile</h1>
        <p>Your profile must be completed before accessing the portal.</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="alert alert-info mb-3">
            <i class="bi bi-info-circle-fill me-1"></i>
            All fields marked with <span class="required-star">*</span> are mandatory.
            You will not be able to access other portal sections until your profile is complete.
        </div>

        <div class="card">
            <div class="card-header"><h6 class="mb-0">Coordinator Profile</h6></div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Full Name <span class="required-star">*</span></label>
                        <input type="text" name="full_name" class="form-control @error('full_name') is-invalid @enderror"
                            value="{{ old('full_name', $profile->full_name ?? $user->name) }}" required>
                        @error('full_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">This name will be visible to district admin.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Designation <span class="required-star">*</span></label>
                        <input type="text" name="designation" class="form-control @error('designation') is-invalid @enderror"
                            value="{{ old('designation', $profile->designation) }}" placeholder="e.g. Center Coordinator" required>
                        @error('designation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mobile <span class="required-star">*</span></label>
                            <input type="text" name="mobile" class="form-control @error('mobile') is-invalid @enderror"
                                value="{{ old('mobile', $profile->mobile ?? $user->mobile) }}" placeholder="10-digit mobile" maxlength="10" required>
                            @error('mobile')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $profile->email ?? $user->email) }}">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Address <span class="required-star">*</span></label>
                        <textarea name="address" class="form-control @error('address') is-invalid @enderror"
                            rows="2" required>{{ old('address', $profile->address) }}</textarea>
                        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Photograph</label>
                        <input type="file" name="photograph" class="form-control @error('photograph') is-invalid @enderror"
                            accept="image/*">
                        @error('photograph')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">Upload a recent passport-size photograph. Max 2MB.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Other Information</label>
                        <textarea name="other_info" class="form-control" rows="2">{{ old('other_info', $profile->other_info) }}</textarea>
                    </div>

                    <button type="submit" class="btn-primary-custom">
                        <i class="bi bi-check-lg"></i> Save & Continue to Portal
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
