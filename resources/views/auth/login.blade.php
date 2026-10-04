@extends('layouts.auth')

@section('content')
<div class="auth-card">
    <div class="auth-logo">
        <img src="{{ asset('images/logo.png') }}" alt="Mission Samarthya Logo" style="width: 80px; height: 80px; margin-bottom: 1rem; object-fit: contain;">
        <h1>Mission Samarthya</h1>
        <p>Monitoring & Management Portal<br>District Administration, Baran</p>
    </div>

    @if(session('error'))
        <div class="alert alert-danger"><i class="bi bi-exclamation-circle me-1"></i> {{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="alert alert-success"><i class="bi bi-check-circle me-1"></i> {{ session('success') }}</div>
    @endif
    @if(session('info'))
        <div class="alert alert-info"><i class="bi bi-info-circle me-1"></i> {{ session('info') }}</div>
    @endif

    <div class="divider"></div>

    <form method="POST" action="{{ route('login.submit') }}" id="loginForm">
        @csrf

        <div class="form-group">
            <label for="username">Username</label>
            <div class="input-group">
                <i class="bi bi-person"></i>
                <input type="text" id="username" name="username"
                    value="{{ old('username') }}"
                    class="{{ $errors->has('username') ? 'is-invalid' : '' }}"
                    placeholder="Enter your username"
                    autocomplete="username" autofocus required>
            </div>
            @error('username')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <div class="input-group">
                <i class="bi bi-lock"></i>
                <input type="password" id="password" name="password"
                    class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                    placeholder="Enter your password"
                    autocomplete="current-password" required>
                <i class="bi bi-eye toggle-password" onclick="toggleAuthPassword(this)"></i>
            </div>
            @error('password')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="captcha">Security Code (CAPTCHA)</label>
            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                <div style="border: 1.5px solid var(--border); border-radius: 8px; overflow: hidden; background: #f8fafc; height: 46px; display: inline-flex; align-items: center;">
                    <img id="captchaImage" src="{{ route('captcha.image') }}" alt="Security Captcha" style="height: 46px; width: 160px; display: block; object-fit: cover;">
                </div>
                <button type="button" onclick="refreshCaptcha()" title="Refresh Security Code" aria-label="Refresh Security Code"
                    style="height: 46px; width: 46px; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px; border: 1.5px solid var(--border); background: var(--white); color: var(--primary); cursor: pointer; transition: background 0.2s;">
                    <i class="bi bi-arrow-clockwise" style="font-size: 1.25rem;"></i>
                </button>
            </div>
            <div class="input-group">
                <i class="bi bi-shield-check"></i>
                <input type="text" id="captcha" name="captcha"
                    class="{{ $errors->has('captcha') ? 'is-invalid' : '' }}"
                    placeholder="Enter security code above"
                    autocomplete="off" maxlength="6" required>
            </div>
            @error('captcha')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="check-group">
            <input type="checkbox" id="remember" name="remember">
            <label for="remember">Keep me signed in</label>
        </div>

        <button type="submit" class="btn-primary" id="loginBtn">
            <i class="bi bi-box-arrow-in-right"></i> Sign In
        </button>
    </form>

    <p class="footer-text">
        Government of Rajasthan &bull; District Administration, Baran<br>
        Authorized Users Only
    </p>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', function() {
    const btn = document.getElementById('loginBtn');
    btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Signing in...';
    btn.disabled = true;
});

function toggleAuthPassword(icon) {
    const input = document.getElementById('password');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
}

function refreshCaptcha() {
    const img = document.getElementById('captchaImage');
    if (img) {
        img.src = '{{ route('captcha.image') }}?' + Date.now();
        const input = document.getElementById('captcha');
        if (input) {
            input.value = '';
            input.focus();
        }
    }
}
</script>
@endsection
