<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Mission Samarthya Portal — Login</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --primary: #1a3a6b;
            --primary-light: #2355a4;
            --primary-dark: #0f2347;
            --accent: #f7941d;
            --accent-light: #faa83d;
            --success: #198754;
            --danger: #dc3545;
            --warning: #ffc107;
            --bg: #f0f4f8;
            --white: #ffffff;
            --text: #1e293b;
            --muted: #64748b;
            --border: #e2e8f0;
            --shadow: 0 4px 24px rgba(26,58,107,0.10);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #1a3a6b 0%, #2355a4 50%, #1a3a6b 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        .auth-card {
            background: var(--white);
            border-radius: 16px;
            padding: 2.5rem;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.25);
        }
        .auth-logo {
            text-align: center;
            margin-bottom: 2rem;
        }
        .auth-logo .emblem {
            width: 72px;
            height: 72px;
            background: var(--primary);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }
        .auth-logo .emblem i { font-size: 2rem; color: var(--accent); }
        .auth-logo h1 {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary);
            line-height: 1.3;
        }
        .auth-logo p { font-size: 0.85rem; color: var(--muted); margin-top: 0.25rem; }
        .divider { border-top: 1px solid var(--border); margin: 1.5rem 0; }
        .form-group { margin-bottom: 1.25rem; }
        label { display: block; font-size: 0.875rem; font-weight: 500; color: var(--text); margin-bottom: 0.5rem; }
        .input-group { position: relative; }
        .input-group i:not(.toggle-password) {
            position: absolute; left: 0.9rem; top: 50%; transform: translateY(-50%);
            color: var(--muted); font-size: 1rem; pointer-events: none;
        }
        .input-group i.toggle-password {
            position: absolute; right: 0.9rem; top: 50%; transform: translateY(-50%);
            color: var(--muted); font-size: 1.1rem; cursor: pointer; z-index: 10;
        }
        input[type="text"], input[type="password"] {
            width: 100%; padding: 0.7rem 2.4rem 0.7rem 2.4rem;
            border: 1.5px solid var(--border); border-radius: 8px;
            font-size: 0.9rem; font-family: inherit; color: var(--text);
            transition: border-color 0.2s, box-shadow 0.2s; outline: none;
        }
        input:focus { border-color: var(--primary-light); box-shadow: 0 0 0 3px rgba(35,85,164,0.12); }
        .is-invalid { border-color: var(--danger) !important; }
        .invalid-feedback { color: var(--danger); font-size: 0.8rem; margin-top: 0.35rem; display: block; }
        .btn-primary {
            width: 100%; padding: 0.8rem;
            background: var(--primary); color: var(--white);
            border: none; border-radius: 8px; font-size: 0.95rem;
            font-weight: 600; font-family: inherit; cursor: pointer;
            transition: background 0.2s, transform 0.1s;
        }
        .btn-primary:hover { background: var(--primary-light); }
        .btn-primary:active { transform: scale(0.98); }
        .alert {
            padding: 0.75rem 1rem; border-radius: 8px;
            font-size: 0.875rem; margin-bottom: 1rem;
        }
        .alert-danger { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
        .alert-success { background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; }
        .alert-info { background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; }
        .check-group { display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1.5rem; }
        .check-group input[type="checkbox"] { width: 16px; height: 16px; accent-color: var(--primary); }
        .check-group label { margin: 0; font-size: 0.875rem; cursor: pointer; }
        .footer-text { text-align: center; color: var(--muted); font-size: 0.78rem; margin-top: 1.5rem; }
    </style>
</head>
<body>
    @yield('content')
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
        window.togglePassword = togglePassword;
        window.toggleAppPassword = togglePassword;
        window.toggleAuthPassword = togglePassword;
    </script>
</body>
</html>
