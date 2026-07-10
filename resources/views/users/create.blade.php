@extends('layouts.app')
@section('title', 'Create User')

@section('content')
<div class="page-header">
    <div>
        <h1><i class="bi bi-person-plus me-2"></i>Create User</h1>
        <p><a href="{{ route('users.index') }}" class="text-muted">User Management</a> / Create</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header"><h6 class="mb-0">New User Details</h6></div>
            <div class="card-body">
                <form method="POST" action="{{ route('users.store') }}" id="createUserForm">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Full Name <span class="required-star">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}" placeholder="Enter full name" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row">
                        {{-- Username: shown only for District Admin; auto-derived for coordinator --}}
                        <div class="col-md-6 mb-3" id="usernameGroup" style="{{ old('role') === 'center_coordinator' ? 'display:none' : '' }}">
                            <label class="form-label">Username <span class="required-star">*</span></label>
                            <input type="text" name="username" id="usernameInput"
                                class="form-control @error('username') is-invalid @enderror"
                                value="{{ old('username') }}" placeholder="e.g. admin.baran01"
                                {{ old('role', '') !== 'center_coordinator' ? 'required' : '' }}>
                            @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-text">Unique login identifier. Cannot be changed later.</div>
                        </div>
                        <div class="col-md-6 mb-3" id="usernameInfoGroup" style="{{ old('role') === 'center_coordinator' ? '' : 'display:none' }}">
                            <label class="form-label">Username</label>
                            <div class="form-control bg-light text-muted" id="usernamePreview" style="cursor:default">
                                {{ old('role') === 'center_coordinator' ? strtolower(old('center_code', '—')) : '—' }}
                            </div>
                            <div class="form-text"><i class="bi bi-info-circle me-1"></i>Auto-set from Center Code. Not editable.</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Role <span class="required-star">*</span></label>
                            <select name="role" id="roleSelect" class="form-select @error('role') is-invalid @enderror" required>
                                <option value="">Select Role</option>
                                <option value="district_admin" {{ old('role') === 'district_admin' ? 'selected' : '' }}>District Admin</option>
                                <option value="center_coordinator" {{ old('role') === 'center_coordinator' ? 'selected' : '' }}>Center Coordinator</option>
                            </select>
                            @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}" placeholder="Optional">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mobile</label>
                            <input type="text" name="mobile" class="form-control @error('mobile') is-invalid @enderror"
                                value="{{ old('mobile') }}" placeholder="10-digit mobile number" maxlength="10">
                            @error('mobile')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3" id="centerGroup" style="{{ old('role') === 'center_coordinator' ? '' : 'display:none' }}">
                        <label class="form-label">Assign to Center <span class="required-star" id="centerRequired" style="{{ old('role') === 'center_coordinator' ? '' : 'display:none' }}">*</span></label>
                        <select name="center_id" id="centerSelect" class="form-select @error('center_id') is-invalid @enderror"
                            {{ old('role') === 'center_coordinator' ? 'required' : '' }}>
                            <option value="" data-code="">Select Center</option>
                            @foreach($centers as $center)
                                <option value="{{ $center->id }}" data-code="{{ strtolower($center->center_code) }}"
                                    {{ old('center_id') == $center->id ? 'selected' : '' }}>
                                    {{ $center->center_name }} ({{ $center->center_code }})
                                </option>
                            @endforeach
                        </select>
                        @error('center_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">Only centers without an active coordinator are shown. Username will be set to the center code.</div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Password <span class="required-star">*</span></label>
                            <div class="input-group has-validation">
                                <input type="password" id="passwordInput" name="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Min 8 chars, A-Z, a-z, 0-9, special (@#!...)" required>
                                <button class="btn btn-outline-secondary" type="button" onclick="toggleAppPassword(this)"><i class="bi bi-eye"></i></button>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div id="pwdStrengthMsg" class="form-text text-danger" style="display:none"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Confirm Password <span class="required-star">*</span></label>
                            <div class="input-group has-validation">
                                <input type="password" id="passwordConfirmInput" name="password_confirmation"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Repeat password" required>
                                <button class="btn btn-outline-secondary" type="button" onclick="toggleAppPassword(this)"><i class="bi bi-eye"></i></button>
                                <div class="invalid-feedback" id="confirmPwdError">Passwords do not match.</div>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info small mb-3">
                        <i class="bi bi-info-circle me-1"></i>
                        The user will be prompted to change their password on first login.
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-primary-custom">
                            <i class="bi bi-check-lg"></i> Create User
                        </button>
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
(function() {
    const roleSelect    = document.getElementById('roleSelect');
    const centerGroup   = document.getElementById('centerGroup');
    const centerSelect  = document.getElementById('centerSelect');
    const centerRequired= document.getElementById('centerRequired');
    const usernameGroup = document.getElementById('usernameGroup');
    const usernameInfo  = document.getElementById('usernameInfoGroup');
    const usernameInput = document.getElementById('usernameInput');
    const usernamePreview = document.getElementById('usernamePreview');

    function applyRole(role) {
        const isCoord = role === 'center_coordinator';

        // Show / hide center picker
        centerGroup.style.display = isCoord ? '' : 'none';
        centerSelect.required     = isCoord;
        centerRequired.style.display = isCoord ? '' : 'none';

        // Show / hide username field vs info box
        usernameGroup.style.display = isCoord ? 'none' : '';
        usernameInfo.style.display  = isCoord ? '' : 'none';
        usernameInput.required      = !isCoord;

        if (!isCoord) usernamePreview.textContent = '—';
        else updateUsernamePreview();
    }

    function updateUsernamePreview() {
        const selected = centerSelect.options[centerSelect.selectedIndex];
        const code = selected ? (selected.dataset.code || '') : '';
        usernamePreview.textContent = code || '(select a center first)';
    }

    roleSelect.addEventListener('change', function() { applyRole(this.value); });
    centerSelect.addEventListener('change', updateUsernamePreview);

    // On page load (e.g. after validation failure with old input)
    applyRole(roleSelect.value);
})();

// --- Live password validation (industry-standard rules) ---
const ALLOWED_SPECIAL = /[@#!$%&*_\-\.]/;
const ALLOWED_CHARS   = /^[a-zA-Z0-9@#!$%&*_\-\.]+$/;

const pwdInput     = document.getElementById('passwordInput');
const pwdConfirm   = document.getElementById('passwordConfirmInput');
const pwdStrength  = document.getElementById('pwdStrengthMsg');
const confirmError = document.getElementById('confirmPwdError');

function validatePwd() {
    const val = pwdInput.value;
    let msg = '';
    if (val.length === 0) { pwdStrength.style.display = 'none'; validateConfirm(); return; }
    if (val.length < 8)                           msg = 'At least 8 characters required.';
    else if (val.length > 64)                     msg = 'Maximum 64 characters allowed.';
    else if (!/[A-Z]/.test(val))                  msg = 'Must contain at least 1 uppercase letter (A–Z).';
    else if (!/[a-z]/.test(val))                  msg = 'Must contain at least 1 lowercase letter (a–z).';
    else if (!/[0-9]/.test(val))                  msg = 'Must contain at least 1 number (0–9).';
    else if (!ALLOWED_SPECIAL.test(val))          msg = 'Must contain at least 1 special character: @ # ! $ % & * _ - .';
    else if (!ALLOWED_CHARS.test(val))            msg = 'Only letters, numbers and @ # ! $ % & * _ - . are allowed.';

    if (msg) { pwdStrength.textContent = msg; pwdStrength.style.display = 'block'; }
    else      { pwdStrength.style.display = 'none'; }
    validateConfirm();
}

function validateConfirm() {
    if (pwdConfirm.value.length > 0 && pwdInput.value !== pwdConfirm.value) {
        pwdConfirm.classList.add('is-invalid');
        confirmError.style.display = 'block';
    } else {
        pwdConfirm.classList.remove('is-invalid');
        confirmError.style.display = 'none';
    }
}

pwdInput.addEventListener('input', validatePwd);
pwdConfirm.addEventListener('input', validateConfirm);

document.getElementById('createUserForm').addEventListener('submit', function(e) {
    validatePwd();
    if (pwdInput.value !== pwdConfirm.value || pwdStrength.style.display !== 'none') {
        e.preventDefault();
        if (pwdInput.value !== pwdConfirm.value) {
            pwdConfirm.classList.add('is-invalid');
            confirmError.style.display = 'block';
        }
    }
});
</script>
@endpush
@endsection
