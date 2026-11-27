@extends('layouts.app')
@section('title', 'Support & Feedback')

@section('content')
<div class="page-header">
    <div>
        <h1><i class="bi bi-chat-left-dots me-2"></i>Support, Complaints & Feedback</h1>
        <p>
            @if(auth()->user()->isDistrictAdmin())
                Review and address doubts, complaints, requests, and feedback submitted by Center Coordinators
            @else
                Submit your doubts, complaints, requests, or feedback to the District Admin and track resolution status
            @endif
        </p>
    </div>
    @if(auth()->user()->isCenterCoordinator())
    <a href="{{ route('support.create') }}" class="btn-primary-custom">
        <i class="bi bi-plus-lg"></i> New Submission
    </a>
    @endif
</div>

{{-- Lifecycle Summary Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon orange"><i class="bi bi-envelope-exclamation"></i></div>
            <div class="stat-info">
                <h3>{{ $stats['open'] }}</h3>
                <p>Open</p>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-arrow-repeat"></i></div>
            <div class="stat-info">
                <h3>{{ $stats['in_progress'] }}</h3>
                <p>In Progress</p>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-check2-circle"></i></div>
            <div class="stat-info">
                <h3>{{ $stats['resolved'] }}</h3>
                <p>Resolved</p>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon purple"><i class="bi bi-archive"></i></div>
            <div class="stat-info">
                <h3>{{ $stats['closed'] }}</h3>
                <p>Closed</p>
            </div>
        </div>
    </div>
</div>

{{-- Filters --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" action="{{ route('support.index') }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-3">
                <label class="form-label small text-muted mb-1">Search</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Ticket #, subject, description..." value="{{ request('search') }}">
            </div>
            @if(auth()->user()->isDistrictAdmin())
            <div class="col-6 col-md-2">
                <label class="form-label small text-muted mb-1">Center</label>
                <select name="center_id" class="form-select form-select-sm">
                    <option value="">All Centers</option>
                    @foreach($centers as $c)
                        <option value="{{ $c->id }}" {{ (string) request('center_id') === (string) $c->id ? 'selected' : '' }}>
                            {{ $c->center_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="col-6 col-md-2">
                <label class="form-label small text-muted mb-1">Category</label>
                <select name="category" class="form-select form-select-sm">
                    <option value="">All Categories</option>
                    @foreach(\App\Models\SupportTicket::CATEGORIES as $cat)
                        <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small text-muted mb-1">Priority</label>
                <select name="priority" class="form-select form-select-sm">
                    <option value="">All Priorities</option>
                    @foreach(\App\Models\SupportTicket::PRIORITIES as $prio)
                        <option value="{{ $prio }}" {{ request('priority') === $prio ? 'selected' : '' }}>{{ $prio }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-1">
                <label class="form-label small text-muted mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All</option>
                    @foreach(\App\Models\SupportTicket::STATUSES as $st)
                        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                <a href="{{ route('support.index') }}" class="btn btn-sm btn-outline-secondary">Clear</a>
            </div>
        </form>
    </div>
</div>

{{-- Tickets Table --}}
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead>
                    <tr>
                        <th>Ticket #</th>
                        <th>Subject</th>
                        <th>Category</th>
                        <th>Priority</th>
                        @if(auth()->user()->isDistrictAdmin())
                        <th>Center / Coordinator</th>
                        @endif
                        <th>Attachments</th>
                        <th>Replies</th>
                        <th>Status</th>
                        <th>Last Updated</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $ticket)
                    <tr>
                        <td>
                            <a href="{{ route('support.show', $ticket) }}" class="fw-bold text-primary text-decoration-none">
                                <code>{{ $ticket->ticket_number }}</code>
                            </a>
                        </td>
                        <td>
                            <a href="{{ route('support.show', $ticket) }}" class="fw-500 text-dark text-decoration-none">
                                {{ Str::limit($ticket->subject, 45) }}
                            </a>
                            <div class="text-muted small">{{ Str::limit($ticket->description, 60) }}</div>
                        </td>
                        <td>
                            <span class="badge bg-{{ $ticket->getCategoryBadgeClass() }} badge-status">{{ $ticket->category }}</span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $ticket->getPriorityBadgeClass() }} badge-status">{{ $ticket->priority }}</span>
                        </td>
                        @if(auth()->user()->isDistrictAdmin())
                        <td>
                            <div class="fw-500 small">{{ $ticket->center?->center_name ?? '—' }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ $ticket->user?->name ?? '—' }}</div>
                        </td>
                        @endif
                        <td>
                            @if($ticket->attachments_count > 0)
                                <span class="badge bg-light text-dark border"><i class="bi bi-paperclip me-1"></i>{{ $ticket->attachments_count }}</span>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-light text-primary border"><i class="bi bi-chat-dots me-1"></i>{{ $ticket->replies_count }}</span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $ticket->getStatusBadgeClass() }} badge-status">{{ $ticket->status }}</span>
                        </td>
                        <td class="text-muted small">{{ $ticket->updated_at->format('d M Y, h:i A') }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('support.show', $ticket) }}" class="btn btn-sm btn-outline-primary btn-sm-action" title="View & Respond">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if(auth()->user()->isDistrictAdmin())
                                <form method="POST" action="{{ route('support.destroy', $ticket) }}" onsubmit="confirmSwal(event, 'Are you sure you want to permanently delete this ticket and all of its attachments? Once deleted, it cannot be retrieved back.', this)">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger btn-sm-action" title="Delete Permanently">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ auth()->user()->isDistrictAdmin() ? 10 : 9 }}" class="text-center py-4 text-muted">
                            No submissions found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($tickets->hasPages())
    <div class="card-body border-top">{{ $tickets->links() }}</div>
    @endif
</div>
@endsection

