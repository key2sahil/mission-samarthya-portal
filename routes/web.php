<?php

use App\Http\Controllers\ApprovalRequestController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BatchController;
use App\Http\Controllers\CenterController;
use App\Http\Controllers\CoordinatorProfileController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\TimetableController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\PublicLandingPageController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SupportTicketController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — Mission Samarthya Portal
|--------------------------------------------------------------------------
*/

// -------------------------------------------------------
// Public Landing Page & Safe Open Statistics
// -------------------------------------------------------
Route::get('/', [PublicLandingPageController::class, 'index'])->name('home');
Route::get('/api/public/statistics', [PublicLandingPageController::class, 'statistics'])
    ->name('api.public.statistics')
    ->middleware('throttle:60,1');

// -------------------------------------------------------
// Guest Routes
// -------------------------------------------------------
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
    Route::get('/captcha/image', [LoginController::class, 'getCaptchaImage'])->name('captcha.image');
    Route::get('/captcha/audio', [LoginController::class, 'getCaptchaAudio'])->name('captcha.audio');
});

// -------------------------------------------------------
// Authenticated Routes
// -------------------------------------------------------
Route::middleware(['auth'])->group(function () {

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Password Change
    Route::get('/change-password', [LoginController::class, 'showChangePassword'])->name('password.change');
    Route::post('/change-password', [LoginController::class, 'changePassword'])->name('password.update');

    // Coordinator Profile (accessible even before profile completion for coordinators)
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/complete', [CoordinatorProfileController::class, 'complete'])->name('complete');
        Route::post('/complete', [CoordinatorProfileController::class, 'store'])->name('store');
        Route::get('/', [CoordinatorProfileController::class, 'show'])->name('show');
        Route::get('/edit', [CoordinatorProfileController::class, 'edit'])->name('edit');
        Route::put('/edit', [CoordinatorProfileController::class, 'update'])->name('update');
    });

    // All routes below require profile completion for coordinators
    Route::middleware(['profile.complete'])->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Notifications
        Route::prefix('notifications')->name('notifications.')->group(function () {
            Route::get('/', [NotificationController::class, 'index'])->name('index');
            Route::post('/{notification}/read', [NotificationController::class, 'markRead'])->name('read');
            Route::post('/mark-all-read', [NotificationController::class, 'markAllRead'])->name('read-all');
            Route::get('/unread-count', [NotificationController::class, 'unreadCount'])->name('unread-count');
        });

        // Audit Trail
        Route::get('/audit', [AuditLogController::class, 'index'])->name('audit.index');

        // Reports
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [ReportController::class, 'index'])->name('index');
            Route::get('/attendance', [ReportController::class, 'exportAttendance'])->name('attendance');
            Route::get('/participants', [ReportController::class, 'exportParticipants'])->name('participants');
            Route::get('/approvals', [ReportController::class, 'exportApprovals'])->name('approvals');
            Route::get('/audit', [ReportController::class, 'exportAudit'])->name('audit');
        });

        // Batches
        Route::post('/batches/max-capacity', [BatchController::class, 'updateMaxCapacity'])->name('batches.update-max-capacity')->middleware('role:district_admin');
        Route::resource('batches', BatchController::class)->except(['destroy']);
        Route::post('/batches/{batch}/activate', [BatchController::class, 'activate'])->name('batches.activate');
        Route::delete('/batches/{batch}', [BatchController::class, 'destroy'])->name('batches.destroy')->middleware('role:district_admin');
        Route::post('/batches/{batch}/complete', [BatchController::class, 'complete'])->name('batches.complete');

        // Notifications API (Polling)
        Route::prefix('api/notifications')->name('notifications.api.')->group(function () {
            Route::get('/unread', function () {
                $notifications = \App\Models\Notification::where('user_id', auth()->id())
                    ->where('is_read', false)
                    ->latest()
                    ->get();
                return response()->json(['count' => $notifications->count(), 'notifications' => $notifications]);
            })->name('unread');
            
            Route::post('/{notification}/read', function (\App\Models\Notification $notification) {
                if ($notification->user_id !== auth()->id()) abort(403);
                $notification->markAsRead();
                return response()->json(['success' => true]);
            })->name('read');
            
            Route::post('/read-all', function () {
                \App\Models\Notification::where('user_id', auth()->id())->update(['is_read' => true, 'read_at' => now()]);
                return response()->json(['success' => true]);
            })->name('read-all');
        });

        // Timetables
        Route::prefix('timetables')->name('timetables.')->group(function () {
            Route::get('/', [TimetableController::class, 'index'])->name('index');
            Route::post('/', [TimetableController::class, 'store'])->name('store');
            Route::get('/export-template', [TimetableController::class, 'exportTemplate'])->name('export-template');
            Route::post('/import', [TimetableController::class, 'import'])->name('import');
            Route::put('/{timetable}', [TimetableController::class, 'update'])->name('update');
            Route::delete('/{timetable}', [TimetableController::class, 'destroy'])->name('destroy');
            
            // Submission and Approval Workflow
            Route::post('/{timetable}/submit', [TimetableController::class, 'submit'])->name('submit');
            Route::post('/{timetable}/request-edit', [TimetableController::class, 'requestEdit'])->name('request-edit');
            Route::post('/{timetable}/approve', [TimetableController::class, 'approve'])->name('approve')->middleware('role:district_admin');
            Route::post('/{timetable}/reject', [TimetableController::class, 'reject'])->name('reject')->middleware('role:district_admin');
        });

        // Participants
        Route::prefix('participants')->name('participants.')->group(function () {
            Route::get('/', [ParticipantController::class, 'index'])->name('index');
            Route::get('/create', [ParticipantController::class, 'create'])->name('create');
            Route::post('/', [ParticipantController::class, 'store'])->name('store');
            Route::get('/{participant}', [ParticipantController::class, 'show'])->name('show');
            Route::get('/{participant}/edit', [ParticipantController::class, 'edit'])->name('edit');
            Route::put('/{participant}', [ParticipantController::class, 'update'])->name('update');
            Route::post('/{participant}/submit', [ParticipantController::class, 'submit'])->name('submit');
            Route::post('/{participant}/request-edit', [ParticipantController::class, 'requestEdit'])->name('request-edit');
        });

        // Enrollments
        Route::get('/enrollments', [EnrollmentController::class, 'index'])->name('enrollments.index');
        Route::post('/enrollments', [EnrollmentController::class, 'store'])->name('enrollments.store');
        Route::delete('/enrollments/{enrollment}', [EnrollmentController::class, 'destroy'])->name('enrollments.destroy');

        // Attendance
        Route::prefix('attendance')->name('attendance.')->group(function () {
            Route::get('/', [AttendanceController::class, 'index'])->name('index');
            Route::get('/export/excel', [AttendanceController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf', [AttendanceController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/select-session', [AttendanceController::class, 'selectSession'])->name('select-session');
            Route::get('/create/{timetable}', [AttendanceController::class, 'create'])->name('create');
            Route::post('/', [AttendanceController::class, 'store'])->name('store');
            Route::get('/{attendance}', [AttendanceController::class, 'show'])->name('show');
            Route::delete('/{attendance}', [AttendanceController::class, 'destroy'])->name('destroy')->middleware('role:district_admin');
        });

        // Support, Doubts, Complaints, Requests & Feedback
        Route::prefix('support')->name('support.')->group(function () {
            Route::get('/', [SupportTicketController::class, 'index'])->name('index');
            Route::get('/create', [SupportTicketController::class, 'create'])->name('create');
            Route::post('/', [SupportTicketController::class, 'store'])->name('store');
            Route::get('/{ticket}', [SupportTicketController::class, 'show'])->name('show');
            Route::post('/{ticket}/reply', [SupportTicketController::class, 'reply'])->name('reply');
            Route::post('/{ticket}/status', [SupportTicketController::class, 'updateStatus'])->name('update-status')->middleware('role:district_admin');
            Route::delete('/{ticket}', [SupportTicketController::class, 'destroy'])->name('destroy')->middleware('role:district_admin');
        });

        // -------------------------------------------------------
        // District Admin Only Routes
        // -------------------------------------------------------
        Route::middleware(['role:district_admin'])->group(function () {

            // User Management
            Route::resource('users', UserController::class);
            Route::post('/users/{user}/activate', [UserController::class, 'activate'])->name('users.activate');
            Route::post('/users/{user}/deactivate', [UserController::class, 'deactivate'])->name('users.deactivate');
            Route::post('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');

            // Center Management
            Route::resource('centers', CenterController::class)->except(['destroy']);
            Route::post('/centers/{center}/activate', [CenterController::class, 'activate'])->name('centers.activate');
            Route::post('/centers/{center}/deactivate', [CenterController::class, 'deactivate'])->name('centers.deactivate');
            Route::post('/centers/{center}/assign-coordinator', [CenterController::class, 'assignCoordinator'])->name('centers.assign-coordinator');

            // Course Master
            Route::resource('courses', CourseController::class)->except(['destroy', 'show']);
            Route::post('/courses/{course}/activate', [CourseController::class, 'activate'])->name('courses.activate');
            Route::post('/courses/{course}/deactivate', [CourseController::class, 'deactivate'])->name('courses.deactivate');

            // Approval Requests
            Route::prefix('approvals')->name('approvals.')->group(function () {
                Route::get('/', [ApprovalRequestController::class, 'index'])->name('index');
                Route::post('/{approval}/approve', [ApprovalRequestController::class, 'approve'])->name('approve');
                Route::post('/{approval}/reject', [ApprovalRequestController::class, 'reject'])->name('reject');
            });
        });
    });
});


// Language Switch (public, no auth needed)
Route::get('/lang/{locale}', [\App\Http\Controllers\LanguageController::class, 'switch'])
    ->name('lang.switch')
    ->where('locale', 'en|hi');
