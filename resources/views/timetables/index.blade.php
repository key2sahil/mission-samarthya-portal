@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Timetable Management</h2>
        @if(auth()->user()->isCenterCoordinator())
            <div>
                <a href="{{ route('timetables.export-template') }}" class="btn btn-outline-secondary me-2">
                    <i class="fas fa-download"></i> Template
                </a>
                <button class="btn btn-outline-success me-2" data-bs-toggle="modal" data-bs-target="#importTimetableModal">
                    <i class="fas fa-upload"></i> Upload
                </button>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTimetableModal">
                    <i class="fas fa-plus"></i> Add Session
                </button>
            </div>
        @endif
    </div>

    <div class="row">
        <!-- Calendar View -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header">
                    <h5 class="mb-0">Calendar</h5>
                </div>
                <div class="card-body">
                    <div id="calendar"></div>
                </div>
            </div>
        </div>

        <!-- List View -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header">
                    <h5 class="mb-0">Sessions</h5>
                </div>
                <div class="card-body p-0 table-responsive" style="max-height: 600px; overflow-y: auto;">
                    <table class="table table-hover mb-0">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th>Date & Topic</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($timetables as $t)
                                <tr>
                                    <td>
                                        <strong>{{ \Carbon\Carbon::parse($t->date)->format('d M') }}</strong>
                                        <span class="text-muted" style="font-size: 0.75rem;">({{ \Carbon\Carbon::parse($t->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($t->end_time)->format('h:i A') }})</span><br>
                                        <small>{{ $t->topic_details }}</small>
                                        @if($t->meeting_link)
                                            <br><a href="{{ $t->meeting_link }}" target="_blank" rel="noopener noreferrer" class="small text-primary text-decoration-none">
                                                <i class="bi bi-link-45deg"></i> Meeting Link
                                            </a>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $t->status === 'Approved' ? 'success' : ($t->status === 'Submitted' ? 'info' : ($t->status === 'Rejected' ? 'danger' : 'secondary')) }}"
                                            title="{{ $t->status === 'Draft' ? 'Editable — save & re-submit when done' : '' }}">
                                            {{ $t->status }}
                                            @if($t->status === 'Draft')<i class="bi bi-pencil-square ms-1" style="font-size:0.75rem"></i>@endif
                                            @if($t->status === 'Rejected' && $t->latestRejection)
                                                <i class="bi bi-info-circle ms-1" data-bs-toggle="tooltip" title="Reason: {{ $t->latestRejection->remarks }}" style="cursor: help;"></i>
                                            @endif
                                        </span>
                                    </td>
                                    <td>
                                        @if($t->status === 'Draft' || $t->status === 'Rejected')
                                            @if(auth()->user()->isCenterCoordinator())
                                                <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editTimetableModal{{ $t->id }}" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <form action="{{ route('timetables.submit', $t->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-primary" title="Submit">
                                                        <i class="bi bi-send"></i>
                                                    </button>
                                                </form>
                                                <form action="{{ route('timetables.destroy', $t->id) }}" method="POST" class="d-inline" onsubmit="confirmSwal(event, 'Delete this draft?', this)">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>

                                                <!-- Edit Modal -->
                                                @php
                                                    $editMinDate = $t->batch?->start_date?->format('Y-m-d');
                                                    $editMaxDate = $t->batch?->end_date?->format('Y-m-d');
                                                    $editRangeLabel = ($t->batch && $t->batch->start_date && $t->batch->end_date)
                                                        ? $t->batch->start_date->format('d M Y') . ' to ' . $t->batch->end_date->format('d M Y')
                                                        : '';
                                                @endphp
                                                <div class="modal fade text-start" id="editTimetableModal{{ $t->id }}" tabindex="-1">
                                                    <div class="modal-dialog">
                                                        <form action="{{ route('timetables.update', $t->id) }}" method="POST" class="modal-content timetable-edit-form"
                                                            data-min-date="{{ $editMinDate }}" data-max-date="{{ $editMaxDate }}" data-range-label="{{ $editRangeLabel }}">
                                                            @csrf
                                                            @method('PUT')
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Edit Timetable Session</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Date</label>
                                                                    <input type="date" name="date" class="form-control edit-session-date"
                                                                        value="{{ $t->date }}"
                                                                        @if($editMinDate) min="{{ $editMinDate }}" @endif
                                                                        @if($editMaxDate) max="{{ $editMaxDate }}" @endif
                                                                        required>
                                                                    @if($editRangeLabel)
                                                                        <small class="form-text text-muted">Allowed batch schedule: {{ $editRangeLabel }}</small>
                                                                    @endif
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label">Topic Details</label>
                                                                    <input type="text" name="topic_details" class="form-control" value="{{ $t->topic_details }}" required>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-6 mb-3">
                                                                        <label class="form-label">Start Time</label>
                                                                        <input type="time" name="start_time" class="form-control" value="{{ date('H:i', strtotime($t->start_time)) }}" required>
                                                                    </div>
                                                                    <div class="col-md-6 mb-3">
                                                                        <label class="form-label">End Time</label>
                                                                        <input type="time" name="end_time" class="form-control" value="{{ date('H:i', strtotime($t->end_time)) }}" required>
                                                                    </div>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label">Mode</label>
                                                                    <select name="mode" class="form-select session-mode-select" required>
                                                                        <option value="Offline" {{ $t->mode === 'Offline' ? 'selected' : '' }}>Offline</option>
                                                                        <option value="Online" {{ $t->mode === 'Online' ? 'selected' : '' }}>Online</option>
                                                                    </select>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label">
                                                                        Meeting Link (if Online)
                                                                        <span class="required-star meeting-link-star" style="{{ $t->mode === 'Online' ? '' : 'display:none;' }}">*</span>
                                                                    </label>
                                                                    <input type="url" name="meeting_link" class="form-control session-meeting-link"
                                                                        value="{{ $t->meeting_link }}"
                                                                        placeholder="https://meet.google.com/..."
                                                                        {{ $t->mode === 'Online' ? 'required' : '' }}>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                <button type="submit" class="btn btn-primary">Update Draft</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            @endif
                                        @elseif(auth()->user()->isCenterCoordinator() && ($t->status === 'Submitted' || $t->status === 'Approved'))
                                            <form action="{{ route('timetables.request-edit', $t->id) }}" method="POST" class="d-inline" id="requestEditForm{{ $t->id }}">
                                                @csrf
                                                <button type="button" class="btn btn-sm btn-outline-warning" title="Request Edit Permission"
                                                    onclick="confirmRequestEdit({{ $t->id }})">
                                                    <i class="bi bi-unlock"></i> Request Edit
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">No sessions found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Timetable Modal -->
<div class="modal fade" id="addTimetableModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('timetables.store') }}" method="POST" class="modal-content" id="addTimetableForm">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Add Timetable Session</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                @if($errors->any() && old('mode'))
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="mb-3">
                    <label class="form-label">Batch</label>
                    <select name="batch_id" id="addSessionBatchSelect" class="form-select" required>
                        <option value="">Select Batch</option>
                        @foreach($batches as $batch)
                            @if($batch->isActive())
                                <option value="{{ $batch->id }}"
                                    data-status="{{ $batch->status }}"
                                    data-start="{{ $batch->start_date?->format('Y-m-d') }}"
                                    data-end="{{ $batch->end_date?->format('Y-m-d') }}"
                                    data-range-label="{{ $batch->start_date?->format('d M Y') }} to {{ $batch->end_date?->format('d M Y') }}">
                                    {{ $batch->course->course_name ?? 'Course' }} - {{ $batch->batch_name }} ({{ $batch->start_date?->format('d M Y') }} – {{ $batch->end_date?->format('d M Y') }})
                                </option>
                            @endif
                        @endforeach
                    </select>
                    @if($batches->where('status', 'active')->isEmpty())
                        <small class="form-text text-warning"><i class="bi bi-exclamation-circle me-1"></i>No activated batches available. Please activate a batch first.</small>
                    @endif
                </div>
                <div class="mb-3">
                    <label class="form-label">Date</label>
                    <input type="date" name="date" id="addSessionDateInput" class="form-control" disabled required>
                    <small id="addSessionDateHelp" class="form-text text-muted">Select an active batch first to unlock its allowed date range.</small>
                </div>
                <div class="mb-3">
                    <label class="form-label">Topic Details</label>
                    <input type="text" name="topic_details" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Start Time</label>
                        <input type="time" name="start_time" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">End Time</label>
                        <input type="time" name="end_time" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mode</label>
                    <select name="mode" id="addSessionModeSelect" class="form-select session-mode-select" required>
                        <option value="Offline">Offline</option>
                        <option value="Online">Online</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">
                        Meeting Link (if Online)
                        <span class="required-star meeting-link-star" style="display:none;">*</span>
                    </label>
                    <input type="url" name="meeting_link" id="addSessionMeetingLink" class="form-control session-meeting-link" placeholder="https://meet.google.com/...">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save Draft</button>
            </div>
        </form>
    </div>
</div>

<!-- Import Modal -->
<div class="modal fade" id="importTimetableModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('timetables.import') }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Import CSV Timetable</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                @if($errors->any() && !old('mode'))
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <p class="text-muted small">Please download the template, fill it out, and upload it here (CSV format).</p>
                <div class="mb-3">
                    <label class="form-label">Batch</label>
                    <select name="batch_id" class="form-select" required>
                        <option value="">Select Batch</option>
                        @foreach($batches as $batch)
                            @if($batch->isActive())
                                <option value="{{ $batch->id }}">{{ $batch->course->course_name ?? 'Course' }} - {{ $batch->batch_name }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Upload CSV File</label>
                    <input type="file" name="file" class="form-control" accept=".csv" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-success">Import Data</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('styles')
<link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet' />
<style>
    #calendar {
        min-height: 600px;
    }
    .fc-event {
        cursor: pointer;
    }
</style>
@endpush

@push('scripts')
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        var timetables = @json($timetables);
        
        var events = timetables.map(function(t) {
            return {
                id: t.id,
                title: t.topic_details,
                start: t.date + 'T' + t.start_time,
                end: t.date + 'T' + t.end_time,
                color: t.status === 'Draft' ? '#ffc107' : (t.status === 'Submitted' ? '#17a2b8' : (t.status === 'Approved' ? '#28a745' : '#dc3545'))
            };
        });

        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            events: events,
            eventClick: function(info) {
                const session = timetables.find(t => t.id == info.event.id);
                const statusColor = session.status === 'Approved' ? '#28a745' : (session.status === 'Submitted' ? '#17a2b8' : (session.status === 'Draft' ? '#ffc107' : '#dc3545'));
                const meetingLinkHtml = session.meeting_link
                    ? `<p class="mb-2 text-break"><i class="bi bi-link-45deg text-muted me-2"></i><strong>Meeting Link:</strong> <a href="${session.meeting_link}" target="_blank" rel="noopener noreferrer">${session.meeting_link}</a></p>`
                    : (session.mode === 'Online'
                        ? `<p class="mb-2"><i class="bi bi-link-45deg text-muted me-2"></i><strong>Meeting Link:</strong> <span class="text-muted">N/A</span></p>`
                        : '');
                Swal.fire({
                    title: '<h5 class="mb-0">Session Details</h5>',
                    html: `
                        <div class="text-start mt-3" style="font-size: 0.95rem;">
                            <p class="mb-2"><i class="bi bi-book text-muted me-2"></i><strong>Topic:</strong> ${info.event.title}</p>
                            <p class="mb-2"><i class="bi bi-calendar-event text-muted me-2"></i><strong>Date:</strong> ${session.date}</p>
                            <p class="mb-2"><i class="bi bi-clock text-muted me-2"></i><strong>Time:</strong> ${session.start_time} to ${session.end_time}</p>
                            <p class="mb-2"><i class="bi bi-geo-alt text-muted me-2"></i><strong>Mode:</strong> ${session.mode}</p>
                            ${meetingLinkHtml}
                            <p class="mb-0"><i class="bi bi-info-circle text-muted me-2"></i><strong>Status:</strong> <span class="badge" style="background-color: ${statusColor}">${session.status}</span></p>
                        </div>
                    `,
                    icon: 'info',
                    confirmButtonColor: '#1a3a6b',
                    confirmButtonText: 'Close'
                });
            }
        });
        calendar.render();

        // --- Frontend Batch & Date Range Validation for Add Timetable Session ---
        const batchSelect = document.getElementById('addSessionBatchSelect');
        const dateInput   = document.getElementById('addSessionDateInput');
        const dateHelp    = document.getElementById('addSessionDateHelp');
        const addForm     = document.getElementById('addTimetableForm');
        const addModal    = document.getElementById('addTimetableModal');

        function syncBatchDateRange() {
            if (!batchSelect || !dateInput) return;
            const selectedOption = batchSelect.options[batchSelect.selectedIndex];
            const startDate      = selectedOption ? selectedOption.getAttribute('data-start') : null;
            const endDate        = selectedOption ? selectedOption.getAttribute('data-end') : null;
            const rangeLabel     = selectedOption ? selectedOption.getAttribute('data-range-label') : null;

            dateInput.setCustomValidity('');

            if (batchSelect.value && startDate && endDate) {
                dateInput.disabled = false;
                dateInput.min = startDate;
                dateInput.max = endDate;

                if (dateInput.value && (dateInput.value < startDate || dateInput.value > endDate)) {
                    dateInput.value = '';
                }

                if (dateHelp) {
                    dateHelp.textContent = `Allowed batch schedule: ${rangeLabel}`;
                    dateHelp.className = 'form-text text-primary';
                }
            } else {
                dateInput.value = '';
                dateInput.disabled = true;
                dateInput.removeAttribute('min');
                dateInput.removeAttribute('max');

                if (dateHelp) {
                    dateHelp.textContent = 'Select an active batch first to unlock its allowed date range.';
                    dateHelp.className = 'form-text text-muted';
                }
            }
        }

        function validateDateWithinRange(inputEl, minDate, maxDate, rangeLabel) {
            if (!inputEl) return true;
            const val = inputEl.value;
            if (minDate && maxDate && val && (val < minDate || val > maxDate)) {
                const msg = `The date must be within the batch schedule (${rangeLabel || (minDate + ' to ' + maxDate)}).`;
                inputEl.setCustomValidity(msg);
                inputEl.reportValidity();
                return false;
            }
            inputEl.setCustomValidity('');
            return true;
        }

        if (batchSelect) {
            batchSelect.addEventListener('change', syncBatchDateRange);
            syncBatchDateRange();
        }

        if (dateInput) {
            dateInput.addEventListener('change', function() {
                const selectedOption = batchSelect ? batchSelect.options[batchSelect.selectedIndex] : null;
                const startDate  = selectedOption ? selectedOption.getAttribute('data-start') : dateInput.min;
                const endDate    = selectedOption ? selectedOption.getAttribute('data-end') : dateInput.max;
                const rangeLabel = selectedOption ? selectedOption.getAttribute('data-range-label') : '';
                validateDateWithinRange(dateInput, startDate, endDate, rangeLabel);
            });
        }

        // --- Mode -> Compulsory Meeting Link Toggle & Validation ---
        function syncMeetingLinkRequirement(formEl) {
            if (!formEl) return;
            const modeSelect  = formEl.querySelector('.session-mode-select');
            const linkInput   = formEl.querySelector('.session-meeting-link');
            const starEl      = formEl.querySelector('.meeting-link-star');
            if (!modeSelect || !linkInput) return;

            const isOnline = modeSelect.value === 'Online';
            linkInput.required = isOnline;
            if (starEl) {
                starEl.style.display = isOnline ? 'inline' : 'none';
            }
            if (!isOnline) {
                linkInput.setCustomValidity('');
            }
        }

        function validateMeetingLink(formEl) {
            if (!formEl) return true;
            const modeSelect = formEl.querySelector('.session-mode-select');
            const linkInput  = formEl.querySelector('.session-meeting-link');
            if (!modeSelect || !linkInput) return true;

            if (modeSelect.value === 'Online' && !linkInput.value.trim()) {
                linkInput.setCustomValidity('The meeting link is compulsory when the session mode is Online.');
                linkInput.reportValidity();
                return false;
            }
            linkInput.setCustomValidity('');
            return true;
        }

        document.querySelectorAll('.session-mode-select').forEach(function(selectEl) {
            const formEl = selectEl.closest('form');
            selectEl.addEventListener('change', function() {
                syncMeetingLinkRequirement(formEl);
            });
            syncMeetingLinkRequirement(formEl);
        });

        document.querySelectorAll('.session-meeting-link').forEach(function(linkEl) {
            linkEl.addEventListener('input', function() {
                linkEl.setCustomValidity('');
            });
        });

        // Capture-phase submit listener so client-side validation runs before the generic modal AJAX handler
        if (addForm) {
            addForm.addEventListener('submit', function(e) {
                const selectedOption = batchSelect ? batchSelect.options[batchSelect.selectedIndex] : null;
                const status     = selectedOption ? selectedOption.getAttribute('data-status') : '';
                const startDate  = selectedOption ? selectedOption.getAttribute('data-start') : '';
                const endDate    = selectedOption ? selectedOption.getAttribute('data-end') : '';
                const rangeLabel = selectedOption ? selectedOption.getAttribute('data-range-label') : '';

                if (!batchSelect.value || status !== 'active') {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    Swal.fire({
                        title: 'Invalid Batch',
                        text: 'Please select an activated batch.',
                        icon: 'error',
                        confirmButtonColor: '#1a3a6b'
                    });
                    return false;
                }

                if (!validateDateWithinRange(dateInput, startDate, endDate, rangeLabel)) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    return false;
                }

                if (!validateMeetingLink(addForm)) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    return false;
                }
            }, true);
        }

        // Also enforce date bounds and online meeting link on Edit Timetable forms
        document.querySelectorAll('.timetable-edit-form').forEach(function(editForm) {
            const editDateInput = editForm.querySelector('.edit-session-date');
            const minDate       = editForm.getAttribute('data-min-date');
            const maxDate       = editForm.getAttribute('data-max-date');
            const rangeLabel    = editForm.getAttribute('data-range-label');

            if (editDateInput) {
                editDateInput.addEventListener('change', function() {
                    validateDateWithinRange(editDateInput, minDate, maxDate, rangeLabel);
                });
            }

            editForm.addEventListener('submit', function(e) {
                if (!validateDateWithinRange(editDateInput, minDate, maxDate, rangeLabel)) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    return false;
                }
                if (!validateMeetingLink(editForm)) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    return false;
                }
            }, true);
        });

        if (addModal) {
            addModal.addEventListener('hidden.bs.modal', function() {
                setTimeout(function() {
                    syncBatchDateRange();
                    syncMeetingLinkRequirement(addForm);
                }, 0);
            });
        }
    });

    function confirmRequestEdit(id) {
        Swal.fire({
            title: 'Request Edit Permission?',
            html: 'This will send a request to the <strong>District Admin</strong> to unlock this session for editing.<br><br>You will be notified once approved.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#1a3a6b',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, Send Request',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('requestEditForm' + id).submit();
            }
        });
    }
</script>
@endpush
