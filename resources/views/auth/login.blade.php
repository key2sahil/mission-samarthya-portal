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
            <label for="captcha">Security Code (CAPTCHA) <span style="font-size: 0.75rem; color: #dc2626; font-weight: 500;">(Case-sensitive)</span></label>
            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                <div style="border: 1.5px solid var(--border); border-radius: 8px; overflow: hidden; background: #f8fafc; height: 48px; display: inline-flex; align-items: center;">
                    <img id="captchaImage" src="{{ route('captcha.image') }}" alt="Security Captcha" style="height: 48px; width: 175px; display: block; object-fit: cover;">
                </div>
                <button type="button" id="audioCaptchaBtn" onclick="playCaptchaAudio()" title="Listen to CAPTCHA code" aria-label="Listen to CAPTCHA code"
                    style="height: 48px; width: 48px; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px; border: 1.5px solid var(--border); background: var(--white); color: var(--primary); cursor: pointer; transition: all 0.2s;">
                    <i id="audioIcon" class="bi bi-volume-up-fill" style="font-size: 1.25rem;"></i>
                </button>
                <button type="button" onclick="refreshCaptcha()" title="Refresh Security Code" aria-label="Refresh Security Code"
                    style="height: 48px; width: 48px; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px; border: 1.5px solid var(--border); background: var(--white); color: var(--primary); cursor: pointer; transition: background 0.2s;">
                    <i class="bi bi-arrow-clockwise" style="font-size: 1.25rem;"></i>
                </button>
            </div>
            <div class="input-group">
                <i class="bi bi-shield-check"></i>
                <input type="text" id="captcha" name="captcha"
                    class="{{ $errors->has('captcha') ? 'is-invalid' : '' }}"
                    placeholder="Enter 6-char code (Case-sensitive)"
                    autocomplete="off" maxlength="6" required>
            </div>
            <small style="color: var(--text-muted); font-size: 0.75rem; display: block; margin-top: 4px;">
                <i class="bi bi-info-circle"></i> Contains capital letters, small letters, and digits.
            </small>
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

// Web Audio API background static/radio noise generator
let captchaAudioCtx = null;
let currentNoiseSource = null;
let currentNoiseGain = null;
let stopNoiseTimer = null;
let cachedVoices = [];
window.activeCaptchaUtterance = null;

// Preload speech voices as soon as available
function initSpeechVoices() {
    if ('speechSynthesis' in window) {
        cachedVoices = window.speechSynthesis.getVoices();
        window.speechSynthesis.onvoiceschanged = () => {
            cachedVoices = window.speechSynthesis.getVoices();
        };
    }
}
initSpeechVoices();

function getPreferredVoice() {
    if (!cachedVoices.length && 'speechSynthesis' in window) {
        cachedVoices = window.speechSynthesis.getVoices();
    }
    return cachedVoices.find(v => v.lang === 'en-US' && !v.localService) ||
           cachedVoices.find(v => v.lang === 'en-US') ||
           cachedVoices.find(v => v.lang === 'en-GB') ||
           cachedVoices.find(v => v.lang === 'en-IN') ||
           cachedVoices.find(v => v.lang && v.lang.startsWith('en')) ||
           cachedVoices[0] || null;
}

function ensureAudioContext() {
    const AudioContextClass = window.AudioContext || window.webkitAudioContext;
    if (!AudioContextClass) return null;
    if (!captchaAudioCtx || captchaAudioCtx.state === 'closed') {
        captchaAudioCtx = new AudioContextClass();
    }
    if (captchaAudioCtx.state === 'suspended') {
        captchaAudioCtx.resume();
    }
    return captchaAudioCtx;
}

function stopAudioNoise() {
    if (stopNoiseTimer) {
        clearTimeout(stopNoiseTimer);
        stopNoiseTimer = null;
    }
    if (currentNoiseSource) {
        try {
            if (currentNoiseGain && captchaAudioCtx) {
                currentNoiseGain.gain.cancelScheduledValues(captchaAudioCtx.currentTime);
                currentNoiseGain.gain.setValueAtTime(0, captchaAudioCtx.currentTime);
            }
            currentNoiseSource.stop();
            currentNoiseSource.disconnect();
        } catch (e) {}
        currentNoiseSource = null;
        currentNoiseGain = null;
    }
}

function startAudioNoise() {
    try {
        stopAudioNoise();

        const ctx = ensureAudioContext();
        if (!ctx) return;

        // Generate 3 seconds of realistic security static/pink noise with subtle crackle
        const sampleRate = ctx.sampleRate;
        const bufferSize = sampleRate * 3;
        const buffer = ctx.createBuffer(1, bufferSize, sampleRate);
        const output = buffer.getChannelData(0);

        let lastOut = 0.0;
        for (let i = 0; i < bufferSize; i++) {
            const white = Math.random() * 2 - 1;
            lastOut = (lastOut + (0.02 * white)) / 1.02;
            const pop = (Math.random() < 0.002) ? (Math.random() * 0.25 - 0.125) : 0;
            output[i] = (lastOut * 2.5) + (white * 0.05) + pop;
        }

        const source = ctx.createBufferSource();
        source.buffer = buffer;
        source.loop = true;

        // Bandpass filter to create authentic radio static / interference effect
        const filter = ctx.createBiquadFilter();
        filter.type = 'bandpass';
        filter.frequency.value = 1100;
        filter.Q.value = 0.9;

        const gainNode = ctx.createGain();
        const now = ctx.currentTime;
        gainNode.gain.cancelScheduledValues(now);
        gainNode.gain.setValueAtTime(0.005, now);
        gainNode.gain.linearRampToValueAtTime(0.035, now + 0.12);

        source.connect(filter);
        filter.connect(gainNode);
        gainNode.connect(ctx.destination);

        source.start(0);
        currentNoiseSource = source;
        currentNoiseGain = gainNode;
    } catch (e) {
        console.warn('Audio noise could not be started:', e);
    }
}

function refreshCaptcha() {
    if ('speechSynthesis' in window) {
        window.speechSynthesis.cancel();
    }
    stopAudioNoise();

    const audioBtn = document.getElementById('audioCaptchaBtn');
    const audioIcon = document.getElementById('audioIcon');
    if (audioBtn && audioIcon) {
        audioIcon.className = 'bi bi-volume-up-fill';
        audioBtn.style.color = 'var(--primary)';
        audioBtn.disabled = false;
    }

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

function playCaptchaAudio() {
    const btn = document.getElementById('audioCaptchaBtn');
    const icon = document.getElementById('audioIcon');

    if (!btn || btn.disabled) return;

    // Immediately unlock Web Audio API context during user click gesture
    ensureAudioContext();

    icon.className = 'bi bi-soundwave';
    btn.style.color = '#dc2626';
    btn.disabled = true;

    fetch('{{ route('captcha.audio') }}?' + Date.now())
        .then(response => response.json())
        .then(async data => {
            if (!data.phrase) {
                resetAudioBtn();
                return;
            }

            if ('speechSynthesis' in window) {
                // If already speaking, safely cancel and wait 60ms to avoid Chrome interrupt race
                if (window.speechSynthesis.speaking) {
                    window.speechSynthesis.cancel();
                    await new Promise(r => setTimeout(r, 60));
                }

                // Start security radio static noise
                startAudioNoise();

                const utterance = new SpeechSynthesisUtterance(data.phrase);
                window.activeCaptchaUtterance = utterance;

                const voice = getPreferredVoice();
                if (voice) {
                    utterance.voice = voice;
                }

                utterance.rate = 0.82;
                utterance.pitch = 1.0;
                utterance.volume = 1.0;

                let safetyTimer = null;
                const finish = () => {
                    if (safetyTimer) clearTimeout(safetyTimer);
                    stopAudioNoise();
                    window.activeCaptchaUtterance = null;
                    resetAudioBtn();
                };

                utterance.onend = finish;
                utterance.onerror = (e) => {
                    console.warn('SpeechSynthesis event notice:', e.error);
                    finish();
                };

                // Safety timeout
                safetyTimer = setTimeout(() => {
                    if (btn.disabled) {
                        finish();
                    }
                }, 14000);

                // Resume if Chrome put speech into paused state
                if (window.speechSynthesis.paused) {
                    window.speechSynthesis.resume();
                }

                window.speechSynthesis.speak(utterance);
            } else {
                alert('Audio speech is not supported in this browser.');
                resetAudioBtn();
            }
        })
        .catch(err => {
            console.error('Audio CAPTCHA error:', err);
            resetAudioBtn();
        });

    function resetAudioBtn() {
        stopAudioNoise();
        if (icon) icon.className = 'bi bi-volume-up-fill';
        if (btn) {
            btn.style.color = 'var(--primary)';
            btn.disabled = false;
        }
    }
}
</script>
@endsection
