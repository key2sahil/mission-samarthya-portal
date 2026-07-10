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
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — Mission Samarthya Portal
|--------------------------------------------------------------------------
*/

// -------------------------------------------------------
// Guest Routes
// -------------------------------------------------------
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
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
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Notifications (Stage 4)
        Route::middleware(['demo.stage:4'])->group(function () {
            Route::prefix('notifications')->name('notifications.')->group(function () {
                Route::get('/', [NotificationController::class, 'index'])->name('index');
                Route::post('/{notification}/read', [NotificationController::class, 'markRead'])->name('read');
                Route::post('/mark-all-read', [NotificationController::class, 'markAllRead'])->name('read-all');
                Route::get('/unread-count', [NotificationController::class, 'unreadCount'])->name('unread-count');
            });
        });

        // Audit Trail (Stage 4)
        Route::middleware(['demo.stage:4'])->group(function () {
            Route::get('/audit', [AuditLogController::class, 'index'])->name('audit.index');
        });

        // Phase 3: Reports
        Route::middleware('demo.stage:1,3')->group(function () {
            Route::prefix('reports')->name('reports.')->group(function () {
                Route::get('/', [ReportController::class, 'index'])->name('index');
                Route::get('/attendance', [ReportController::class, 'exportAttendance'])->name('attendance');
                Route::get('/participants', [ReportController::class, 'exportParticipants'])->name('participants');
                Route::get('/approvals', [ReportController::class, 'exportApprovals'])->name('approvals');
                Route::get('/audit', [ReportController::class, 'exportAudit'])->name('audit');
            });
        });

        // Batches (Stage 3 — accessible to both roles)
        Route::middleware(['demo.stage:3'])->group(function () {
            Route::resource('batches', BatchController::class)->except(['destroy']);
            Route::post('/batches/{batch}/activate', [BatchController::class, 'activate'])->name('batches.activate');
            Route::post('/batches/{batch}/complete', [BatchController::class, 'complete'])->name('batches.complete');
        });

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

        // Timetables (Phase 2 Stage 1)
        Route::middleware(['demo.stage:1,2'])->group(function () {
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
        });

        // Participants (Phase 2 Stage 2)
        Route::middleware(['demo.stage:2,2'])->group(function () {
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
        });

        // Enrollments (Phase 2 Stage 3)
        Route::middleware(['demo.stage:3,2'])->group(function () {
            Route::get('/enrollments', [EnrollmentController::class, 'index'])->name('enrollments.index');
            Route::post('/enrollments', [EnrollmentController::class, 'store'])->name('enrollments.store');
            Route::delete('/enrollments/{enrollment}', [EnrollmentController::class, 'destroy'])->name('enrollments.destroy');
        });

        // Phase 3: Attendance (Phase 3 Stage 1)
        Route::middleware(['demo.stage:1,3'])->group(function () {
            Route::prefix('attendance')->name('attendance.')->group(function () {
                Route::get('/', [AttendanceController::class, 'index'])->name('index');
                Route::get('/select-session', [AttendanceController::class, 'selectSession'])->name('select-session');
                Route::get('/create/{timetable}', [AttendanceController::class, 'create'])->name('create');
                Route::post('/', [AttendanceController::class, 'store'])->name('store');
                Route::get('/{attendance}', [AttendanceController::class, 'show'])->name('show');
            });
        });

        // -------------------------------------------------------
        // District Admin Only Routes
        // -------------------------------------------------------
        Route::middleware(['role:district_admin'])->group(function () {

            // User Management (Stage 1 — no stage guard needed)
            Route::resource('users', UserController::class)->except(['destroy']);
            Route::post('/users/{user}/activate', [UserController::class, 'activate'])->name('users.activate');
            Route::post('/users/{user}/deactivate', [UserController::class, 'deactivate'])->name('users.deactivate');
            Route::post('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');

            // Center Management (Stage 2)
            Route::middleware(['demo.stage:2'])->group(function () {
                Route::resource('centers', CenterController::class)->except(['destroy']);
                Route::post('/centers/{center}/activate', [CenterController::class, 'activate'])->name('centers.activate');
                Route::post('/centers/{center}/deactivate', [CenterController::class, 'deactivate'])->name('centers.deactivate');
                Route::post('/centers/{center}/assign-coordinator', [CenterController::class, 'assignCoordinator'])->name('centers.assign-coordinator');
            });

            // Course Master (Stage 2)
            Route::middleware(['demo.stage:2'])->group(function () {
                Route::resource('courses', CourseController::class)->except(['destroy', 'show']);
                Route::post('/courses/{course}/activate', [CourseController::class, 'activate'])->name('courses.activate');
                Route::post('/courses/{course}/deactivate', [CourseController::class, 'deactivate'])->name('courses.deactivate');
            });

            // Approval Requests (Phase 2 Stage 1)
            Route::middleware(['demo.stage:1,2'])->group(function () {
                Route::prefix('approvals')->name('approvals.')->group(function () {
                    Route::get('/', [App\Http\Controllers\ApprovalRequestController::class, 'index'])->name('index');
                    Route::post('/{approval}/approve', [App\Http\Controllers\ApprovalRequestController::class, 'approve'])->name('approve');
                    Route::post('/{approval}/reject', [App\Http\Controllers\ApprovalRequestController::class, 'reject'])->name('reject');
                });
            });
        });
    });
});


// Language Switch (public, no auth needed)
Route::get('/lang/{locale}', [\App\Http\Controllers\LanguageController::class, 'switch'])
    ->name('lang.switch')
    ->where('locale', 'en|hi');
