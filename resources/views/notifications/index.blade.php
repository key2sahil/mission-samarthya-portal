@extends('layouts.app')
@section('title', 'Notifications')

@section('content')
<div class="page-header">
    <div>
        <h1><i class="bi bi-bell me-2"></i>Notifications</h1>
        <p>Internal notifications from the Mission Samarthya system</p>
    </div>
    <form method="POST" action="{{ route('notifications.read-all') }}">
        @csrf
        <button type="submit" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-check2-all"></i> Mark All Read
        </button>
    </form>
</div>

<div class="card">
    <div class="card-body p-0">
        @forelse($notifications as $notif)
        @php
            $iconBg = match($notif->type) {
                'success' => '#f0fdf4',
                'warning' => '#fff7ed',
                'danger'  => '#fef2f2',
                default   => '#eff6ff',
            };
            $iconColor = match($notif->type) {
                'success' => '#16a34a',
                'warning' => '#f59e0b',
                'danger'  => '#dc3545',
                default   => '#3b82f6',
            };
            $iconName = match($notif->type) {
                'success' => 'check-circle',
                'warning' => 'exclamation-triangle',
                'danger'  => 'x-circle',
                default   => 'info-circle',
            };
        @endphp
        <div class="d-flex align-items-start gap-3 p-3 border-bottom {{ $notif->is_read ? '' : 'bg-light' }}">
            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                style="width:40px;height:40px;background:{{ $iconBg }}">
                <i class="bi bi-{{ $iconName }}"
                    style="color:{{ $iconColor }};"></i>
            </div>
            <div class="flex-grow-1">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="fw-600">{{ $notif->title }}</span>
                    <span class="text-muted small">{{ $notif->created_at->diffForHumans() }}</span>
                </div>
                <p class="mb-1 small text-muted">{{ $notif->message }}</p>
                <div class="d-flex align-items-center gap-3">
                    @if($notif->module === 'support' && $notif->record_id)
                        <a href="{{ route('support.show', $notif->record_id) }}" class="small text-primary fw-500 text-decoration-none">
                            <i class="bi bi-box-arrow-up-right me-1"></i>View Submission
                        </a>
                    @endif
                    @if(!$notif->is_read)
                        <form method="POST" action="{{ route('notifications.read', $notif) }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-link p-0 small text-primary">Mark as read</button>
                        </form>
                    @else
                        <span class="small text-muted"><i class="bi bi-check2-all"></i> Read {{ $notif->read_at?->format('d M H:i') }}</span>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="text-center py-5 text-muted">
            <i class="bi bi-bell-slash fs-1 d-block mb-3"></i>
            No notifications yet.
        </div>
        @endforelse
    </div>
    @if($notifications->hasPages())
    <div class="card-body border-top">{{ $notifications->links() }}</div>
    @endif
</div>
@endsection
