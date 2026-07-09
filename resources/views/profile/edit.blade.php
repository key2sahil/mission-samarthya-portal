@extends('layouts.app')
@section('title', 'Edit Profile')

@section('content')
<div class="page-header">
    <div>
        <h1><i class="bi bi-person-badge me-2"></i>Edit Profile</h1>
        <p><a href="{{ route('profile.show') }}" class="text-muted">My Profile</a> / Edit</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header"><h6 class="mb-0">Update Profile</h6></div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Full Name <span class="required-star">*</span></label>
                        <input type="text" name="full_name" class="form-control @error('full_name') is-invalid @enderror"
                            value="{{ old('full_name', $profile?->full_name ?? $user->name) }}" required>
                        @error('full_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">This name is visible to district admin.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Designation <span class="required-star">*</span></label>
                        <input type="text" name="designation" class="form-control @error('designation') is-invalid @enderror"
                            value="{{ old('designation', $profile?->designation) }}" required>
                        @error('designation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mobile <span class="required-star">*</span></label>
                            <input type="text" name="mobile" class="form-control @error('mobile') is-invalid @enderror"
                                value="{{ old('mobile', $profile?->mobile) }}" maxlength="10" required>
                            @error('mobile')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $profile?->email) }}">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Address <span class="required-star">*</span></label>
                        <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="2" required>{{ old('address', $profile?->address) }}</textarea>
                        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Update Photograph</label>
                        @if($profile?->photograph)
                            <div class="mb-2">
                                <img src="{{ Storage::url($profile->photograph) }}" alt="Current" class="rounded" style="height:60px;width:60px;object-fit:cover;">
                                <span class="text-muted small ms-2">Current photo</span>
                            </div>
                        @endif
                        <input type="file" name="photograph" class="form-control @error('photograph') is-invalid @enderror" accept="image/*">
                        @error('photograph')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">Leave blank to keep current photo. Max 2MB.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Other Information</label>
                        <textarea name="other_info" class="form-control" rows="2">{{ old('other_info', $profile?->other_info) }}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-primary-custom"><i class="bi bi-check-lg"></i> Save Changes</button>
                        <a href="{{ route('profile.show') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
