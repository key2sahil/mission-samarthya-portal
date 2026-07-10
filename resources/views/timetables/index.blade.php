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

    @if(auth()->user()->isCenterCoordinator() && isset($rejectedRequests) && $rejectedRequests->count() > 0)
        <div class="mb-4">
            @foreach($rejectedRequests as $req)
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Request Rejected:</strong> Your {{ $req->type === 'timetable_edit' ? 'request to edit the timetable' : 'timetable submission' }} was rejected by the District Admin on {{ $req->updated_at->format('d M Y') }}.<br>
                    <strong>Reason given:</strong> {{ $req->remarks ?? 'No specific reason provided.' }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endforeach
        </div>
    @endif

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
                <div class="card-body p-0" style="max-height: 600px; overflow-y: auto;">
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
                                        <strong>{{ \Carbon\Carbon::parse($t->date)->format('d M') }}</strong><br>
                                        <small>{{ $t->topic_details }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $t->status === 'Approved' ? 'success' : ($t->status === 'Submitted' ? 'info' : ($t->status === 'Rejected' ? 'danger' : 'secondary')) }}"
                                            title="{{ $t->status === 'Draft' ? 'Editable — save & re-submit when done' : '' }}">
                                            {{ $t->status }}
                                            @if($t->status === 'Draft')<i class="bi bi-pencil-square ms-1" style="font-size:0.75rem"></i>@endif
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
                                                <form action="{{ route('timetables.destroy', $t->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this draft?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>

                                                <!-- Edit Modal -->
                                                <div class="modal fade text-start" id="editTimetableModal{{ $t->id }}" tabindex="-1">
                                                    <div class="modal-dialog">
                                                        <form action="{{ route('timetables.update', $t->id) }}" method="POST" class="modal-content">
                                                            @csrf
                                                            @method('PUT')
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Edit Timetable Session</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Date</label>
                                                                    <input type="date" name="date" class="form-control" value="{{ $t->date }}" required>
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
                                                                    <select name="mode" class="form-select" required>
                                                                        <option value="Offline" {{ $t->mode === 'Offline' ? 'selected' : '' }}>Offline</option>
                                                                        <option value="Online" {{ $t->mode === 'Online' ? 'selected' : '' }}>Online</option>
                                                                    </select>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label">Meeting Link (if Online)</label>
                                                                    <input type="url" name="meeting_link" class="form-control" value="{{ $t->meeting_link }}">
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
        <form action="{{ route('timetables.store') }}" method="POST" class="modal-content">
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
                    <select name="batch_id" class="form-select" required>
                        <option value="">Select Batch</option>
                        @foreach($batches as $batch)
                            <option value="{{ $batch->id }}">{{ $batch->course->course_name ?? 'Course' }} - {{ $batch->batch_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Date</label>
                    <input type="date" name="date" class="form-control" required>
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
                    <select name="mode" class="form-select" required>
                        <option value="Offline">Offline</option>
                        <option value="Online">Online</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Meeting Link (if Online)</label>
                    <input type="url" name="meeting_link" class="form-control">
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
                            <option value="{{ $batch->id }}">{{ $batch->course->course_name ?? 'Course' }} - {{ $batch->batch_name }}</option>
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
                Swal.fire({
                    title: '<h5 class="mb-0">Session Details</h5>',
                    html: `
                        <div class="text-start mt-3" style="font-size: 0.95rem;">
                            <p class="mb-2"><i class="bi bi-book text-muted me-2"></i><strong>Topic:</strong> ${info.event.title}</p>
                            <p class="mb-2"><i class="bi bi-calendar-event text-muted me-2"></i><strong>Date:</strong> ${session.date}</p>
                            <p class="mb-2"><i class="bi bi-clock text-muted me-2"></i><strong>Time:</strong> ${session.start_time} to ${session.end_time}</p>
                            <p class="mb-2"><i class="bi bi-geo-alt text-muted me-2"></i><strong>Mode:</strong> ${session.mode}</p>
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
@if($errors->any() && old('mode'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var myModal = new bootstrap.Modal(document.getElementById('addTimetableModal'));
        myModal.show();
    });
</script>
@elseif($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var myModal = new bootstrap.Modal(document.getElementById('importTimetableModal'));
        myModal.show();
    });
</script>
@endif
@endpush
