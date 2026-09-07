@extends('layouts.app')
@section('title', 'Change Password')

@section('content')
<div class="page-header">
    <div>
        <h1><i class="bi bi-key me-2"></i>Change Password</h1>
        <p>Update your account password</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-5">
        @if(auth()->user()->must_change_password)
        <div class="alert alert-warning mb-3">
            <i class="bi bi-exclamation-triangle-fill me-1"></i>
            <strong>Required:</strong> You must change your password before continuing.
        </div>
        @endif

        <div class="card">
            <div class="card-header"><h6 class="mb-0">Change Password</h6></div>
            <div class="card-body">
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Current Password <span class="required-star">*</span></label>
                        <div class="input-group has-validation">
                            <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword(this)" tabindex="-1">
                                <i class="bi bi-eye"></i>
                            </button>
                            @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">New Password <span class="required-star">*</span></label>
                        <div class="input-group has-validation">
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                                placeholder="Min 8 chars, mixed case, numbers, symbols" required>
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword(this)" tabindex="-1">
                                <i class="bi bi-eye"></i>
                            </button>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Confirm New Password <span class="required-star">*</span></label>
                        <div class="input-group has-validation">
                            <input type="password" name="password_confirmation" class="form-control" required>
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword(this)" tabindex="-1">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="alert alert-info small">
                        <i class="bi bi-info-circle me-1"></i>
                        Password must be at least 8 characters, contain an uppercase letter, a lowercase letter, a number, and a special character.
                    </div>

                    <button type="submit" class="btn-primary-custom">
                        <i class="bi bi-shield-check"></i> Update Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function togglePassword(btn) {
    if (!btn) return;
    const container = btn.closest('.input-group') || btn.closest('.form-group') || btn.parentElement;
    if (!container) return;
    const input = container.querySelector('input');
    const icon = btn.tagName === 'I' ? btn : (btn.querySelector('i') || btn);
    if (!input) return;

    if (input.type === 'password') {
        input.type = 'text';
        if (icon && icon.classList) {
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        }
    } else {
        input.type = 'password';
        if (icon && icon.classList) {
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }
}
</script>
@endpush
