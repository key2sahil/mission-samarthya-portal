<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Mission Samarthya Portal</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --primary: #1a3a6b;
            --primary-light: #2355a4;
            --primary-dark: #0f2347;
            --accent: #f7941d;
            --sidebar-width: 260px;
            --topbar-height: 60px;
            --bg: #f0f4f8;
            --border: #e2e8f0;
            --text: #1e293b;
            --muted: #64748b;
            --white: #ffffff;
            --shadow: 0 2px 12px rgba(26,58,107,0.08);
        }
        * { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); margin: 0; }

        /* ---- Sidebar ---- */
        .sidebar {
            position: fixed; top: 0; left: 0; bottom: 0;
            width: var(--sidebar-width);
            background: var(--primary);
            display: flex; flex-direction: column;
            z-index: 1000; transition: transform 0.3s ease;
        }
        .sidebar-brand {
            padding: 1.1rem 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex; align-items: center; gap: 0.75rem;
        }
        .sidebar-brand .brand-icon {
            width: 40px; height: 40px; background: var(--accent);
            border-radius: 10px; display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .sidebar-brand .brand-icon i { color: var(--white); font-size: 1.2rem; }
        .sidebar-brand .brand-text h6 { color: var(--white); font-size: 0.85rem; font-weight: 700; margin: 0; line-height: 1.2; }
        .sidebar-brand .brand-text span { color: rgba(255,255,255,0.55); font-size: 0.72rem; }

        .sidebar-nav { flex: 1; overflow-y: auto; padding: 1rem 0; }
        .nav-section-title {
            font-size: 0.65rem; font-weight: 600; letter-spacing: 0.08em;
            text-transform: uppercase; color: rgba(255,255,255,0.4);
            padding: 0.75rem 1.25rem 0.35rem;
        }
        .nav-item a {
            display: flex; align-items: center; gap: 0.75rem;
            padding: 0.6rem 1.25rem; color: rgba(255,255,255,0.75);
            text-decoration: none; font-size: 0.875rem; font-weight: 500;
            border-radius: 0; transition: all 0.18s; position: relative;
        }
        .nav-item a i { font-size: 1.1rem; flex-shrink: 0; }
        .nav-item a:hover { background: rgba(255,255,255,0.1); color: var(--white); }
        .nav-item a.active {
            background: rgba(255,255,255,0.15); color: var(--white);
            border-left: 3px solid var(--accent);
        }
        .nav-badge {
            margin-left: auto; background: var(--accent); color: var(--white);
            font-size: 0.7rem; font-weight: 700; padding: 0.15rem 0.45rem;
            border-radius: 20px; min-width: 1.3rem; text-align: center;
        }
        .nav-item a.nav-locked {
            opacity: 0.38; cursor: not-allowed; pointer-events: none;
        }
        .nav-locked-badge {
            margin-left: auto; background: rgba(255,255,255,0.15); color: rgba(255,255,255,0.5);
            font-size: 0.62rem; font-weight: 600; padding: 0.15rem 0.45rem;
            border-radius: 20px; letter-spacing: 0.03em;
        }
        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar-user { display: flex; align-items: center; gap: 0.75rem; }
        .user-avatar {
            width: 36px; height: 36px; background: var(--accent);
            border-radius: 50%; display: flex; align-items: center;
            justify-content: center; flex-shrink: 0;
        }
        .user-avatar i { color: var(--white); font-size: 1rem; }
        .user-info h6 { color: var(--white); font-size: 0.8rem; font-weight: 600; margin: 0; }
        .user-info span { color: rgba(255,255,255,0.5); font-size: 0.7rem; }

        /* ---- Topbar ---- */
        .topbar {
            position: fixed; top: 0; left: var(--sidebar-width); right: 0;
            height: var(--topbar-height);
            background: var(--white); border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 1.5rem; z-index: 999; box-shadow: var(--shadow);
        }
        .topbar-title { font-size: 1rem; font-weight: 600; color: var(--text); }
        .topbar-actions { display: flex; align-items: center; gap: 0.5rem; }
        .notif-btn {
            position: relative; background: none; border: none;
            width: 38px; height: 38px; border-radius: 8px; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            color: var(--muted); transition: background 0.18s;
        }
        .notif-btn:hover { background: var(--bg); color: var(--primary); }
        .notif-badge {
            position: absolute; top: 4px; right: 4px;
            background: #dc3545; color: var(--white);
            font-size: 0.62rem; font-weight: 700;
            width: 16px; height: 16px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
        }
        .topbar .logout-form button {
            background: none; border: 1px solid var(--border);
            padding: 0.4rem 0.85rem; border-radius: 8px;
            font-size: 0.8rem; font-weight: 500; color: var(--muted);
            cursor: pointer; transition: all 0.18s; display: flex; align-items: center; gap: 0.4rem;
        }
        .topbar .logout-form button:hover { background: #fef2f2; border-color: #fecaca; color: #dc3545; }

        /* ---- Main Content ---- */
        .main-content {
            margin-left: var(--sidebar-width);
            margin-top: var(--topbar-height);
            padding: 1.75rem;
            min-height: calc(100vh - var(--topbar-height));
        }
        .page-header {
            display: flex; align-items: flex-start; justify-content: space-between;
            margin-bottom: 1.5rem; gap: 0.75rem; flex-wrap: wrap;
        }
        .page-header h1 { font-size: 1.35rem; font-weight: 700; color: var(--text); margin: 0; }
        .page-header p { font-size: 0.875rem; color: var(--muted); margin: 0.25rem 0 0; }

        /* ---- Cards ---- */
        .card { border: 1px solid var(--border); border-radius: 12px; box-shadow: var(--shadow); background: var(--white); }
        .card-header { background: var(--white) !important; border-bottom: 1px solid var(--border); padding: 1rem 1.25rem; border-radius: 12px 12px 0 0 !important; }
        .card-body { padding: 1.25rem; }

        /* ---- Stat Cards ---- */
        .stat-card {
            background: var(--white); border: 1px solid var(--border);
            border-radius: 12px; padding: 1.25rem; display: flex;
            align-items: center; gap: 1rem; box-shadow: var(--shadow);
            transition: transform 0.18s, box-shadow 0.18s;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(26,58,107,0.12); }
        .stat-icon {
            width: 52px; height: 52px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .stat-icon i { font-size: 1.5rem; }
        .stat-icon.blue { background: #eff6ff; color: var(--primary-light); }
        .stat-icon.green { background: #f0fdf4; color: #16a34a; }
        .stat-icon.orange { background: #fff7ed; color: var(--accent); }
        .stat-icon.red { background: #fef2f2; color: #dc3545; }
        .stat-icon.purple { background: #faf5ff; color: #7c3aed; }
        .stat-info h3 { font-size: 1.6rem; font-weight: 700; color: var(--text); margin: 0; }
        .stat-info p { font-size: 0.8rem; color: var(--muted); margin: 0; }

        /* ---- Tables ---- */
        .table { font-size: 0.875rem; }
        .table thead th { background: var(--bg); font-weight: 600; font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.04em; color: var(--muted); border-bottom: 1px solid var(--border); }
        .table tbody tr:hover { background: #f8fafc; }
        .table td { vertical-align: middle; border-color: var(--border); }

        /* ---- Badges ---- */
        .badge-status { font-size: 0.75rem; padding: 0.3rem 0.6rem; border-radius: 6px; font-weight: 500; }

        /* ---- Buttons ---- */
        .btn { font-size: 0.875rem; font-weight: 500; border-radius: 8px; }
        .btn-primary-custom {
            background: var(--primary); color: var(--white); border: none;
            padding: 0.5rem 1.1rem; border-radius: 8px; font-size: 0.875rem;
            font-weight: 500; cursor: pointer; display: inline-flex; align-items: center; gap: 0.4rem;
            text-decoration: none; transition: background 0.18s;
        }
        .btn-primary-custom:hover { background: var(--primary-light); color: var(--white); }
        .btn-sm-action {
            padding: 0.3rem 0.6rem; font-size: 0.78rem; border-radius: 6px;
        }

        /* ---- Alerts ---- */
        .alert { border-radius: 10px; font-size: 0.875rem; border: none; }
        .alert-success { background: #f0fdf4; color: #166534; border-left: 4px solid #16a34a; }
        .alert-danger  { background: #fef2f2; color: #991b1b; border-left: 4px solid #dc3545; }
        .alert-warning { background: #fffbeb; color: #92400e; border-left: 4px solid #f59e0b; }
        .alert-info    { background: #eff6ff; color: #1e40af; border-left: 4px solid #3b82f6; }

        /* ---- Forms ---- */
        .form-label { font-size: 0.875rem; font-weight: 500; color: var(--text); }
        .form-control, .form-select { font-size: 0.875rem; border-color: var(--border); border-radius: 8px; }
        .form-control:focus, .form-select:focus { border-color: var(--primary-light); box-shadow: 0 0 0 3px rgba(35,85,164,0.1); }
        .form-text { font-size: 0.78rem; color: var(--muted); }
        .required-star { color: #dc3545; }

        /* ---- Pagination ---- */
        .pagination .page-link { color: var(--primary); border-color: var(--border); font-size: 0.875rem; }
        .pagination .page-item.active .page-link { background: var(--primary); border-color: var(--primary); }

        /* ---- Mobile Toggle ---- */
        .sidebar-toggle { display: none; background: none; border: none; font-size: 1.3rem; color: var(--text); cursor: pointer; }
        .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.4); z-index: 999; }

        @media (max-width: 991px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .sidebar-overlay.open { display: block; }
            .topbar { left: 0; }
            .main-content { margin-left: 0; padding: 1rem; }
            .sidebar-toggle { display: block; }
            .page-header { flex-direction: column; align-items: flex-start; }
            .page-header .btn-primary-custom, .page-header .btn { width: 100%; justify-content: center; }
        }
        @media (max-width: 575px) {
            .main-content { padding: 0.75rem; }
            .stat-card { padding: 1rem; }
            .card-body { padding: 1rem; }
            .btn-sm-action { min-width: 34px; min-height: 34px; display: inline-flex; align-items: center; justify-content: center; }
            .table { font-size: 0.8rem; }
        }

        .must-change-password-alert {
            position: fixed; top: var(--topbar-height); left: var(--sidebar-width); right: 0; z-index: 998;
            margin: 0; border-radius: 0; border: none; border-bottom: 1px solid #fcd34d;
            background: #fffbeb; color: #92400e; padding: 0.6rem 1.75rem;
            font-size: 0.85rem;
        }
        body.has-password-alert .main-content { margin-top: calc(var(--topbar-height) + 38px); }
        @media (max-width: 991px) {
            .must-change-password-alert { left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body class="{{ auth()->check() && auth()->user()->must_change_password ? 'has-password-alert' : '' }}">
    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon"><img src="{{ asset('images/logo.png') }}" alt="Logo" style="width: 100%; height: 100%; object-fit: contain;"></div>
            <div class="brand-text">
                <h6>Mission Samarthya</h6>
                <span>Management Portal</span>
            </div>
        </div>

        <nav class="sidebar-nav">
            @php 
                $demoPhase = 99;
                $demoStage = 99; 
            @endphp

            <div class="nav-section-title">Main</div>
            <div class="nav-item">
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </div>

            {{-- Notifications: Stage 4 --}}
            <div class="nav-item">
                @if($demoPhase > 1 || $demoStage >= 4)
                    <a href="{{ route('notifications.index') }}" class="{{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                        <i class="bi bi-bell"></i> Notifications
                        @php $unreadCount = \App\Services\NotificationService::unreadCount(auth()->id()); @endphp
                        @if($unreadCount > 0)
                            <span class="nav-badge">{{ $unreadCount }}</span>
                        @endif
                    </a>
                @else
                    <a href="#" class="nav-locked">
                        <i class="bi bi-bell"></i> Notifications
                        <span class="nav-locked-badge"><i class="bi bi-lock-fill"></i></span>
                    </a>
                @endif
            </div>

            @if(auth()->user()->isDistrictAdmin())
            <div class="nav-section-title">Administration</div>

            {{-- User Management: Stage 1 --}}
            <div class="nav-item">
                <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> User Management
                </a>
            </div>

            {{-- Centers: Stage 2 --}}
            <div class="nav-item">
                @if($demoPhase > 1 || $demoStage >= 2)
                    <a href="{{ route('centers.index') }}" class="{{ request()->routeIs('centers.*') ? 'active' : '' }}">
                        <i class="bi bi-building"></i> Samarthya Centers
                    </a>
                @else
                    <a href="#" class="nav-locked">
                        <i class="bi bi-building"></i> Samarthya Centers
                        <span class="nav-locked-badge"><i class="bi bi-lock-fill"></i></span>
                    </a>
                @endif
            </div>

            {{-- Courses: Stage 2 --}}
            <div class="nav-item">
                @if($demoPhase > 1 || $demoStage >= 2)
                    <a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">
                        <i class="bi bi-book"></i> Course Master
                    </a>
                @else
                    <a href="#" class="nav-locked">
                        <i class="bi bi-book"></i> Course Master
                        <span class="nav-locked-badge"><i class="bi bi-lock-fill"></i></span>
                    </a>
                @endif
            </div>

            {{-- Approval Requests (Phase 2) --}}
            <div class="nav-item">
                @if($demoPhase >= 2)
                    <a href="{{ route('approvals.index') }}" class="{{ request()->routeIs('approvals.*') ? 'active' : '' }}">
                        <i class="bi bi-ui-checks"></i> Approval Requests
                        @php $pendingApprovals = \App\Models\ApprovalRequest::where('status', 'Pending')->count(); @endphp
                        @if($pendingApprovals > 0)
                            <span class="nav-badge">{{ $pendingApprovals }}</span>
                        @endif
                    </a>
                @else
                    <a href="#" class="nav-locked">
                        <i class="bi bi-ui-checks"></i> Approval Requests
                        <span class="nav-locked-badge"><i class="bi bi-lock-fill"></i></span>
                    </a>
                @endif
            </div>
            @endif

            {{-- Batches: Stage 3 --}}
            <div class="nav-section-title">Academic</div>
            <div class="nav-item">
                @if($demoPhase > 1 || $demoStage >= 3)
                    <a href="{{ route('batches.index') }}" class="{{ request()->routeIs('batches.*') ? 'active' : '' }}">
                        <i class="bi bi-collection"></i> Batches
                    </a>
                @else
                    <a href="#" class="nav-locked">
                        <i class="bi bi-collection"></i> Batches
                        <span class="nav-locked-badge"><i class="bi bi-lock-fill"></i></span>
                    </a>
                @endif
            </div>
            
            <div class="nav-item">
                @if($demoPhase > 2 || ($demoPhase == 2 && $demoStage >= 2))
                    <a href="{{ route('participants.index') }}" class="{{ request()->routeIs('participants.*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i> Participants
                    </a>
                @else
                    <a href="#" class="nav-locked">
                        <i class="bi bi-people"></i> Participants
                        <span class="nav-locked-badge"><i class="bi bi-lock-fill"></i></span>
                    </a>
                @endif
            </div>
            
            @if(auth()->user()->isCenterCoordinator())
            <div class="nav-item">
                @if($demoPhase > 2 || ($demoPhase == 2 && $demoStage >= 3))
                    <a href="{{ route('enrollments.index') }}" class="{{ request()->routeIs('enrollments.*') ? 'active' : '' }}">
                        <i class="bi bi-person-lines-fill"></i> Batch Enrollments
                    </a>
                @else
                    <a href="#" class="nav-locked">
                        <i class="bi bi-person-lines-fill"></i> Batch Enrollments
                        <span class="nav-locked-badge"><i class="bi bi-lock-fill"></i></span>
                    </a>
                @endif
            </div>
            @endif
            
            <div class="nav-item">
                @if($demoPhase > 2 || ($demoPhase == 2 && $demoStage >= 1))
                    <a href="{{ route('timetables.index') }}" class="{{ request()->routeIs('timetables.*') ? 'active' : '' }}">
                        <i class="bi bi-calendar-week"></i> Timetables
                    </a>
                @else
                    <a href="#" class="nav-locked">
                        <i class="bi bi-calendar-week"></i> Timetables
                        <span class="nav-locked-badge"><i class="bi bi-lock-fill"></i></span>
                    </a>
                @endif
            </div>

            {{-- Attendance: Phase 3 --}}
            <div class="nav-item">
                @if($demoPhase >= 3)
                    <a href="{{ route('attendance.index') }}" class="{{ request()->routeIs('attendance.*') ? 'active' : '' }}">
                        <i class="bi bi-camera-video"></i> Daily Attendance
                    </a>
                @else
                    <a href="#" class="nav-locked">
                        <i class="bi bi-camera-video"></i> Daily Attendance
                        <span class="nav-locked-badge"><i class="bi bi-lock-fill"></i> Phase 3</span>
                    </a>
                @endif
            </div>

            @if(auth()->user()->isCenterCoordinator())
            <div class="nav-section-title">Profile</div>
            <div class="nav-item">
                <a href="{{ route('profile.show') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge"></i> My Profile
                </a>
            </div>
            @endif

            {{-- Reports & Audit Trail: Stage 4 --}}
            <div class="nav-section-title">System</div>
            
            @if(auth()->user()->isDistrictAdmin())
            <div class="nav-item">
                @if($demoPhase > 3 || ($demoPhase == 3 && $demoStage >= 3))
                    <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-spreadsheet"></i> Reports
                    </a>
                @else
                    <a href="#" class="nav-locked">
                        <i class="bi bi-file-earmark-spreadsheet"></i> Reports
                        <span class="nav-locked-badge"><i class="bi bi-lock-fill"></i> Phase 3</span>
                    </a>
                @endif
            </div>
            @endif
            <div class="nav-item">
                @if($demoPhase > 1 || $demoStage >= 4)
                    <a href="{{ route('audit.index') }}" class="{{ request()->routeIs('audit.*') ? 'active' : '' }}">
                        <i class="bi bi-clock-history"></i> Audit Trail
                    </a>
                @else
                    <a href="#" class="nav-locked">
                        <i class="bi bi-clock-history"></i> Audit Trail
                        <span class="nav-locked-badge"><i class="bi bi-lock-fill"></i></span>
                    </a>
                @endif
            </div>
            <div class="nav-item">
                <a href="{{ route('password.change') }}" class="{{ request()->routeIs('password.*') ? 'active' : '' }}">
                    <i class="bi bi-key"></i> Change Password
                </a>
            </div>
        </nav>

        <div class="sidebar-footer">
            <div class="sidebar-user">
                <div class="user-avatar"><i class="bi bi-person-fill"></i></div>
                <div class="user-info">
                    <h6>{{ Str::limit(auth()->user()->name, 22) }}</h6>
                    <span>{{ auth()->user()->getRoleLabel() }}</span>
                </div>
            </div>
        </div>
    </aside>

    <!-- Topbar -->
    <header class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="sidebar-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button>
            <span class="topbar-title">@yield('title', 'Dashboard')</span>
        </div>
        <div class="topbar-actions">
            <a href="{{ route('notifications.index') }}" class="notif-btn" title="Notifications">
                <i class="bi bi-bell"></i>
                @if(($unreadCount ?? 0) > 0)
                    <span class="notif-badge">{{ $unreadCount }}</span>
                @endif
            </a>
            <form method="POST" action="{{ route('logout') }}" class="logout-form">
                @csrf
                <button type="submit"><i class="bi bi-box-arrow-right"></i> Logout</button>
            </form>
        </div>
    </header>

    <!-- Password Change Warning -->
    @if(auth()->user()->must_change_password)
    <div class="must-change-password-alert">
        <i class="bi bi-exclamation-triangle-fill me-1"></i>
        <strong>Security Notice:</strong> You are required to change your password.
        <a href="{{ route('password.change') }}" style="color: #92400e; font-weight: 600;">Change now →</a>
    </div>
    @endif

    <!-- Main Content -->
    <main class="main-content">
        {{-- Flash Messages --}}
        @foreach(['success', 'error', 'warning', 'info'] as $type)
            @if(session($type))
                <div class="alert alert-{{ $type === 'error' ? 'danger' : $type }} alert-dismissible fade show mb-3" role="alert">
                    <i class="bi bi-{{ $type === 'success' ? 'check-circle' : ($type === 'error' ? 'x-circle' : ($type === 'warning' ? 'exclamation-triangle' : 'info-circle')) }} me-1"></i>
                    {{ session($type) }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        @endforeach

        @yield('content')
    </main>

    <!-- Required JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

        // Delegated click handler as a safety net for any eye icons in password input groups
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('button, .toggle-password');
            if (!btn) return;
            if (btn.getAttribute('onclick')) return; // already handled by inline onclick
            const icon = btn.tagName === 'I' ? btn : btn.querySelector('i.bi-eye, i.bi-eye-slash');
            if (icon && btn.closest('.input-group')) {
                togglePassword(btn);
            }
        });
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
            document.getElementById('sidebarOverlay').classList.toggle('open');
        }
        function closeSidebar() {
            document.getElementById('sidebar').classList.remove('open');
            document.getElementById('sidebarOverlay').classList.remove('open');
        }

        // Initialize tooltips
        document.addEventListener('DOMContentLoaded', function () {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            });
        });

        // --- Live Notifications Polling ---
        let lastUnreadCount = {{ \App\Services\NotificationService::unreadCount(auth()->id()) ?? 0 }};
        
        function playNotificationBell() {
            try {
                const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                
                // Main tone
                const osc = audioCtx.createOscillator();
                const gainNode = audioCtx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(880, audioCtx.currentTime); // A5
                osc.frequency.exponentialRampToValueAtTime(440, audioCtx.currentTime + 0.5); // Slide down
                
                gainNode.gain.setValueAtTime(0.5, audioCtx.currentTime);
                gainNode.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.5);
                
                osc.connect(gainNode);
                gainNode.connect(audioCtx.destination);
                
                osc.start();
                osc.stop(audioCtx.currentTime + 0.5);
            } catch (e) {
                console.log("Audio API not supported");
            }
        }

        function pollNotifications() {
            fetch('{{ route("notifications.api.unread") }}', {
                headers: { 'Accept': 'application/json' }
            })
            .then(res => res.json())
            .then(data => {
                if (data.count > lastUnreadCount) {
                    // New notification arrived!
                    playNotificationBell();
                    
                    // Show a toast
                    if (data.notifications && data.notifications.length > 0) {
                        const latest = data.notifications[0];
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: latest.type === 'danger' ? 'error' : 'success',
                            title: latest.title,
                            text: latest.message,
                            showConfirmButton: false,
                            timer: 5000,
                            timerProgressBar: true
                        });
                    }
                }
                
                lastUnreadCount = data.count;
                
                // Update badges
                document.querySelectorAll('.notif-badge, .nav-badge').forEach(badge => {
                    if (data.count > 0) {
                        badge.textContent = data.count;
                        badge.style.display = 'inline-flex';
                    } else {
                        badge.style.display = 'none';
                    }
                });
            })
            .catch(err => console.error(err));
        }

        // Poll every 15 seconds
        setInterval(pollNotifications, 15000);

        function confirmSwal(event, text, element) {
            event.preventDefault();
            Swal.fire({
                title: 'Confirm Action',
                text: text,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#002050',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, proceed!'
            }).then((result) => {
                if (result.isConfirmed) {
                    if (element.tagName === 'FORM') {
                        element.submit();
                    } else {
                        element.closest('form').submit();
                    }
                }
            });
        }

        // Generic AJAX form submission for Modals to display validation errors inline
        document.addEventListener('submit', function(e) {
            const form = e.target;
            const modal = form.closest('.modal');
            
            // Only intercept forms inside modals that are NOT using confirmSwal (since confirmSwal handles its own flow)
            // Wait, confirmSwal triggers form.submit() programmatically, which bypasses this listener anyway.
            // But if the form has a normal submit button, we catch it here.
            if (modal) {
                e.preventDefault();
                
                const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
                const originalBtnHtml = submitBtn ? submitBtn.innerHTML : '';
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...';
                }

                // Clear previous errors
                form.querySelectorAll('.invalid-feedback.ajax-error').forEach(el => el.remove());
                form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
                const existingAlert = form.querySelector('.alert.ajax-error');
                if (existingAlert) existingAlert.remove();

                fetch(form.action, {
                    method: form.method || 'POST',
                    body: new FormData(form),
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    redirect: 'manual'
                })
                .then(response => {
                    if (response.type === 'opaqueredirect') {
                        // Success! Controller returned a redirect (e.g. back()->with('success'))
                        window.location.reload();
                        return;
                    }
                    
                    if (!response.ok) {
                        if (response.status === 422) {
                            return response.json().then(data => {
                                // Display validation errors
                                if (data.errors) {
                                    // Handle specific modal_error or general errors
                                    if (data.errors.modal_error || data.errors.error) {
                                        const msg = data.errors.modal_error ? data.errors.modal_error[0] : data.errors.error[0];
                                        const alertHtml = `<div class="alert alert-danger ajax-error mb-3"><i class="bi bi-exclamation-triangle-fill me-1"></i> ${msg}</div>`;
                                        const modalBody = form.querySelector('.modal-body');
                                        if (modalBody) modalBody.insertAdjacentHTML('afterbegin', alertHtml);
                                    }
                                    
                                    for (const field in data.errors) {
                                        const input = form.querySelector(`[name="${field}"]`);
                                        if (input) {
                                            input.classList.add('is-invalid');
                                            input.insertAdjacentHTML('afterend', `<div class="invalid-feedback ajax-error">${data.errors[field][0]}</div>`);
                                        } else if (field !== 'modal_error' && field !== 'error') {
                                            const alertHtml = `<div class="alert alert-danger ajax-error mb-3"><i class="bi bi-exclamation-triangle-fill me-1"></i> ${data.errors[field][0]}</div>`;
                                            const modalBody = form.querySelector('.modal-body');
                                            if (modalBody) modalBody.insertAdjacentHTML('afterbegin', alertHtml);
                                        }
                                    }
                                }
                            });
                        } else {
                            // Other server errors
                            const alertHtml = `<div class="alert alert-danger ajax-error mb-3">An unexpected server error occurred (${response.status}).</div>`;
                            const modalBody = form.querySelector('.modal-body');
                            if (modalBody) modalBody.insertAdjacentHTML('afterbegin', alertHtml);
                        }
                    } else {
                        // 200 OK (if controller returns JSON on success instead of redirect)
                        window.location.reload();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    const alertHtml = `<div class="alert alert-danger ajax-error mb-3">A network error occurred. Please try again.</div>`;
                    const modalBody = form.querySelector('.modal-body');
                    if (modalBody) modalBody.insertAdjacentHTML('afterbegin', alertHtml);
                })
                .finally(() => {
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalBtnHtml;
                    }
                });
            }
        });

        // Reset modal forms and clear AJAX errors when any modal is closed
        document.addEventListener('hidden.bs.modal', function (e) {
            const modal = e.target;
            const forms = modal.querySelectorAll('form');
            forms.forEach(form => {
                form.reset(); // Restores inputs to their original HTML values
                form.querySelectorAll('.invalid-feedback.ajax-error').forEach(el => el.remove());
                form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
                form.querySelectorAll('.alert.ajax-error').forEach(el => el.remove());
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
