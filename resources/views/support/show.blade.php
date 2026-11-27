@extends('layouts.app')
@section('title', $ticket->ticket_number . ' — ' . $ticket->subject)

@section('content')
<div class="page-header">
    <div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <h1 class="mb-0"><i class="bi bi-chat-left-dots me-2"></i>{{ $ticket->subject }}</h1>
            <span class="badge bg-{{ $ticket->getCategoryBadgeClass() }} badge-status">{{ $ticket->category }}</span>
            <span class="badge bg-{{ $ticket->getPriorityBadgeClass() }} badge-status">Priority: {{ $ticket->priority }}</span>
            <span class="badge bg-{{ $ticket->getStatusBadgeClass() }} badge-status">{{ $ticket->status }}</span>
        </div>
        <p class="mt-1 mb-0">
            <a href="{{ route('support.index') }}" class="text-muted">Support & Feedback</a> / <code>{{ $ticket->ticket_number }}</code>
        </p>
    </div>
    <div class="d-flex gap-2 align-items-center flex-wrap">
        @if(auth()->user()->isDistrictAdmin())
            <form method="POST" action="{{ route('support.update-status', $ticket) }}" class="d-flex align-items-center gap-2">
                @csrf
                <select name="status" class="form-select form-select-sm" style="width: 145px;">
                    @foreach(\App\Models\SupportTicket::STATUSES as $st)
                        <option value="{{ $st }}" {{ $ticket->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-sm btn-primary text-nowrap">
                    <i class="bi bi-check2-circle"></i> Update Status
                </button>
            </form>
            <form method="POST" action="{{ route('support.destroy', $ticket) }}" onsubmit="confirmSwal(event, 'Are you sure you want to permanently delete this ticket and all of its attachments? Once deleted, it cannot be retrieved back.', this)">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-trash"></i> Delete
                </button>
            </form>
        @endif
        <a href="{{ route('support.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>

{{-- Status Lifecycle Tracker --}}
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0"><i class="bi bi-diagram-3 me-2 text-primary"></i>Status Lifecycle</h6>
        <span class="small text-muted">
            Submitted on {{ $ticket->created_at->format('d M Y, h:i A') }}
            @if($ticket->resolved_at) &bull; Resolved on {{ $ticket->resolved_at->format('d M Y, h:i A') }} @endif
            @if($ticket->closed_at) &bull; Closed on {{ $ticket->closed_at->format('d M Y, h:i A') }} @endif
        </span>
    </div>
    <div class="card-body">
        <div class="d-flex align-items-center justify-content-around flex-wrap gap-2">
            @php
                $lifecycleSteps = [
                    'Open'        => ['icon' => 'envelope-open', 'desc' => 'Submitted by Center'],
                    'In Progress' => ['icon' => 'gear-wide-connected', 'desc' => 'Under Admin Review'],
                    'Resolved'    => ['icon' => 'check2-circle', 'desc' => 'Addressed by Admin'],
                    'Closed'      => ['icon' => 'lock', 'desc' => 'Completed & Archived'],
                ];
                $statusKeys = array_keys($lifecycleSteps);
                $currentIdx = array_search($ticket->status, $statusKeys);
            @endphp
            @foreach($lifecycleSteps as $stepName => $meta)
                @php
                    $thisIdx   = array_search($stepName, $statusKeys);
                    $isDone    = $thisIdx < $currentIdx;
                    $isCurrent = $thisIdx === $currentIdx;
                @endphp
                <div class="d-flex align-items-center">
                    <div class="text-center" style="min-width: 130px;">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-1 shadow-sm"
                            style="width:42px;height:42px;background:{{ $isCurrent ? 'var(--primary)' : ($isDone ? '#198754' : '#e2e8f0') }}">
                            <i class="bi bi-{{ $isDone ? 'check-lg' : $meta['icon'] }} text-{{ $isCurrent || $isDone ? 'white' : 'muted' }}" style="font-size:1rem;"></i>
                        </div>
                        <div style="font-size:0.82rem;color:{{ $isCurrent ? 'var(--primary)' : ($isDone ? '#198754' : '#64748b') }};font-weight:{{ $isCurrent ? '700' : '500' }}">
                            {{ $stepName }}
                        </div>
                        <div class="text-muted" style="font-size:0.7rem;">{{ $meta['desc'] }}</div>
                    </div>
                    @if(!$loop->last)
                        <div class="d-none d-sm-block" style="height:3px;width:48px;background:{{ $isDone ? '#198754' : '#e2e8f0' }};margin-bottom:28px;"></div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Left Column: Original Submission + Replies Thread + Reply Form --}}
    <div class="col-lg-8">
        {{-- Initial Submission Card --}}
        <div class="card mb-4 border-primary border-opacity-25">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width:34px;height:34px;">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <div>
                        <div class="fw-bold small">{{ $ticket->user?->name ?? 'Center Coordinator' }}</div>
                        <div class="text-muted" style="font-size:0.74rem;">
                            {{ $ticket->center?->center_name ?? 'Center' }} &bull; Original Submission
                        </div>
                    </div>
                </div>
                <span class="text-muted small">{{ $ticket->created_at->format('d M Y, h:i A') }}</span>
            </div>
            <div class="card-body">
                <div class="mb-3" style="white-space: pre-line; font-size: 0.92rem;">{{ $ticket->description }}</div>

                @if($ticket->initialAttachments->isNotEmpty())
                    <hr>
                    <div class="small fw-semibold text-muted mb-2">
                        <i class="bi bi-paperclip me-1"></i>Supporting Documents / Images ({{ $ticket->initialAttachments->count() }})
                    </div>
                    <div class="row g-2">
                        @foreach($ticket->initialAttachments as $att)
                            <div class="col-sm-6 col-md-4">
                                <div class="border rounded p-2 h-100 d-flex flex-column justify-content-between bg-light">
                                    @if($att->isImage())
                                        <a href="{{ Storage::url($att->file_path) }}" target="_blank" class="d-block mb-2 text-center">
                                            <img src="{{ Storage::url($att->file_path) }}" alt="{{ $att->file_name }}"
                                                class="img-fluid rounded border" style="max-height: 110px; object-fit: cover;">
                                        </a>
                                    @else
                                        <div class="text-center py-3 text-primary">
                                            <i class="bi bi-file-earmark-text fs-2"></i>
                                        </div>
                                    @endif
                                    <div class="d-flex align-items-center justify-content-between gap-1 mt-1">
                                        <div class="text-truncate small" title="{{ $att->file_name }}">
                                            <strong>{{ $att->file_name }}</strong><br>
                                            <span class="text-muted" style="font-size:0.7rem;">{{ $att->getFormattedSize() }}</span>
                                        </div>
                                        <a href="{{ Storage::url($att->file_path) }}" target="_blank" download="{{ $att->file_name }}"
                                            class="btn btn-sm btn-outline-primary btn-sm-action flex-shrink-0" title="Download">
                                            <i class="bi bi-download"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Replies / Discussion Thread --}}
        <h6 class="text-uppercase text-muted small fw-bold mb-3">
            <i class="bi bi-chat-dots me-1"></i>Responses & Updates ({{ $ticket->replies->count() }})
        </h6>

        @forelse($ticket->replies as $reply)
            @php
                $isAdminReply = $reply->user && $reply->user->isDistrictAdmin();
            @endphp
            <div class="card mb-3 {{ $isAdminReply ? 'border-start border-4 border-primary' : 'border-start border-4 border-warning' }}">
                <div class="card-header py-2 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle {{ $isAdminReply ? 'bg-primary' : 'bg-warning text-dark' }} text-white d-inline-flex align-items-center justify-content-center" style="width:30px;height:30px;">
                            <i class="bi bi-{{ $isAdminReply ? 'shield-check' : 'person' }}"></i>
                        </div>
                        <div>
                            <span class="fw-bold small">{{ $reply->user?->name ?? 'User' }}</span>
                            <span class="badge {{ $isAdminReply ? 'bg-primary' : 'bg-info text-dark' }} ms-1" style="font-size:0.68rem;">
                                {{ $isAdminReply ? 'District Admin' : 'Center Coordinator' }}
                            </span>
                        </div>
                    </div>
                    <span class="text-muted small">{{ $reply->created_at->format('d M Y, h:i A') }}</span>
                </div>
                <div class="card-body py-3">
                    <div style="white-space: pre-line; font-size: 0.9rem;">{{ $reply->message }}</div>

                    @if($reply->attachments->isNotEmpty())
                        <hr class="my-2">
                        <div class="small fw-semibold text-muted mb-2">
                            <i class="bi bi-paperclip me-1"></i>Attachments ({{ $reply->attachments->count() }})
                        </div>
                        <div class="row g-2">
                            @foreach($reply->attachments as $att)
                                <div class="col-sm-6 col-md-4">
                                    <div class="border rounded p-2 h-100 d-flex flex-column justify-content-between bg-light">
                                        @if($att->isImage())
                                            <a href="{{ Storage::url($att->file_path) }}" target="_blank" class="d-block mb-2 text-center">
                                                <img src="{{ Storage::url($att->file_path) }}" alt="{{ $att->file_name }}"
                                                    class="img-fluid rounded border" style="max-height: 95px; object-fit: cover;">
                                            </a>
                                        @endif
                                        <div class="d-flex align-items-center justify-content-between gap-1">
                                            <div class="text-truncate small" title="{{ $att->file_name }}">
                                                <i class="bi bi-file-earmark me-1 text-primary"></i>{{ $att->file_name }}
                                                <div class="text-muted" style="font-size:0.68rem;">{{ $att->getFormattedSize() }}</div>
                                            </div>
                                            <a href="{{ Storage::url($att->file_path) }}" target="_blank" download="{{ $att->file_name }}"
                                                class="btn btn-sm btn-outline-primary btn-sm-action flex-shrink-0" title="Download">
                                                <i class="bi bi-download"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="card mb-4">
                <div class="card-body text-center text-muted py-4">
                    <i class="bi bi-chat-square-text fs-3 d-block mb-2"></i>
                    No responses posted yet.
                </div>
            </div>
        @endforelse

        {{-- Reply / Address Form --}}
        @if($ticket->status !== 'Closed' || auth()->user()->isDistrictAdmin())
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="bi bi-reply-fill me-1 text-primary"></i>
                    {{ auth()->user()->isDistrictAdmin() ? 'Address / Respond to Center Coordinator' : 'Add Follow-up Reply / Supporting Documents' }}
                </h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('support.reply', $ticket) }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Message / Response <span class="required-star">*</span></label>
                        <textarea name="message" rows="4" class="form-control @error('message') is-invalid @enderror"
                            placeholder="{{ auth()->user()->isDistrictAdmin() ? 'Write your response, resolution notes, or instructions for the Center Coordinator...' : 'Write your follow-up message...' }}"
                            required>{{ old('message') }}</textarea>
                        @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-{{ auth()->user()->isDistrictAdmin() ? '8' : '12' }} mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label mb-0">
                                    <i class="bi bi-paperclip me-1"></i>Attach Supporting Documents / Images
                                </label>
                                <button type="button" id="addMoreReplyAttachmentBtn" class="btn btn-sm btn-outline-primary py-0 px-2">
                                    <i class="bi bi-plus-lg me-1"></i>Add More
                                </button>
                            </div>
                            <div id="replyAttachmentsContainer">
                                <div class="input-group input-group-sm mb-2 reply-attachment-row">
                                    <input type="file" name="attachments[]"
                                        class="form-control form-control-sm @error('attachments') is-invalid @enderror @error('attachments.*') is-invalid @enderror"
                                        accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx,.csv,.txt,.zip">
                                    <button type="button" class="btn btn-outline-danger remove-reply-attachment-btn" title="Remove" style="display: none;">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="form-text">Click <strong>+ Add More</strong> to attach additional files one by one (up to 10 files, max 10 MB each).</div>
                            @error('attachments')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            @error('attachments.*')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        @if(auth()->user()->isDistrictAdmin())
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Set Ticket Status</label>
                            <select name="status" class="form-select form-select-sm">
                                @foreach(\App\Models\SupportTicket::STATUSES as $st)
                                    @php
                                        $defaultStatus = $ticket->status === 'Open' ? 'In Progress' : $ticket->status;
                                    @endphp
                                    <option value="{{ $st }}" {{ old('status', $defaultStatus) === $st ? 'selected' : '' }}>
                                        {{ $st }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text">Update lifecycle status with this reply.</div>
                        </div>
                        @endif
                    </div>

                    <button type="submit" class="btn-primary-custom">
                        <i class="bi bi-send"></i> {{ auth()->user()->isDistrictAdmin() ? 'Send Response' : 'Post Reply' }}
                    </button>
                </form>
            </div>
        </div>
        @else
        <div class="alert alert-secondary mt-3">
            <i class="bi bi-lock-fill me-1"></i> This ticket is marked as <strong>Closed</strong>.
        </div>
        @endif
    </div>

    {{-- Right Column: Submission Metadata --}}
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h6 class="mb-0">Submission Details</h6></div>
            <div class="card-body">
                <table class="table table-borderless mb-0 small">
                    <tr>
                        <th class="text-muted" width="42%">Ticket Number</th>
                        <td><code>{{ $ticket->ticket_number }}</code></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Status</th>
                        <td><span class="badge bg-{{ $ticket->getStatusBadgeClass() }} badge-status">{{ $ticket->status }}</span></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Category</th>
                        <td><span class="badge bg-{{ $ticket->getCategoryBadgeClass() }} badge-status">{{ $ticket->category }}</span></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Priority</th>
                        <td><span class="badge bg-{{ $ticket->getPriorityBadgeClass() }} badge-status">{{ $ticket->priority }}</span></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Center</th>
                        <td>{{ $ticket->center?->center_name ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Submitted By</th>
                        <td>{{ $ticket->user?->name ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Created On</th>
                        <td>{{ $ticket->created_at->format('d M Y, h:i A') }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Last Updated</th>
                        <td>{{ $ticket->updated_at->format('d M Y, h:i A') }}</td>
                    </tr>
                    @if($ticket->resolved_at)
                    <tr>
                        <th class="text-muted">Resolved On</th>
                        <td class="text-success fw-semibold">{{ $ticket->resolved_at->format('d M Y, h:i A') }}</td>
                    </tr>
                    @endif
                    @if($ticket->closed_at)
                    <tr>
                        <th class="text-muted">Closed On</th>
                        <td>{{ $ticket->closed_at->format('d M Y, h:i A') }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const container  = document.getElementById('replyAttachmentsContainer');
        const addMoreBtn = document.getElementById('addMoreReplyAttachmentBtn');
        const maxFiles   = 10;

        function updateReplyRemoveButtons() {
            if (!container) return;
            const rows = container.querySelectorAll('.reply-attachment-row');
            rows.forEach(function(row) {
                const removeBtn = row.querySelector('.remove-reply-attachment-btn');
                if (removeBtn) {
                    removeBtn.style.display = rows.length > 1 ? 'inline-flex' : 'none';
                }
            });
            if (addMoreBtn) {
                addMoreBtn.disabled = rows.length >= maxFiles;
            }
        }

        if (addMoreBtn && container) {
            addMoreBtn.addEventListener('click', function() {
                const rows = container.querySelectorAll('.reply-attachment-row');
                if (rows.length >= maxFiles) {
                    Swal.fire({
                        title: 'Maximum Limit Reached',
                        text: 'You can attach up to 10 supporting files.',
                        icon: 'info',
                        confirmButtonColor: '#1a3a6b'
                    });
                    return;
                }

                const div = document.createElement('div');
                div.className = 'input-group input-group-sm mb-2 reply-attachment-row';
                div.innerHTML = `
                    <input type="file" name="attachments[]" class="form-control form-control-sm"
                        accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx,.csv,.txt,.zip">
                    <button type="button" class="btn btn-outline-danger remove-reply-attachment-btn" title="Remove">
                        <i class="bi bi-trash"></i>
                    </button>
                `;
                container.appendChild(div);
                updateReplyRemoveButtons();
            });

            container.addEventListener('click', function(e) {
                const removeBtn = e.target.closest('.remove-reply-attachment-btn');
                if (removeBtn) {
                    const rows = container.querySelectorAll('.reply-attachment-row');
                    if (rows.length > 1) {
                        removeBtn.closest('.reply-attachment-row').remove();
                        updateReplyRemoveButtons();
                    }
                }
            });

            updateReplyRemoveButtons();
        }
    });
</script>
@endpush
@endsection

