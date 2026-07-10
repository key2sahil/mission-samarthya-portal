@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="mb-4">
        <h2>Approval Requests</h2>
        <p class="text-muted">Review and process requests submitted by Center Coordinators.</p>
    </div>
    
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Type</th>
                            <th>Center</th>
                            <th>Request Details</th>
                            <th>Status</th>
                            <th>Submitted At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $request)
                            <tr>
                                <td>{{ $requests->firstItem() + $loop->index }}</td>
                                <td>
                                    @if($request->type === 'timetable')
                                        <span class="badge bg-info text-dark">Timetable Submission</span>
                                    @elseif($request->type === 'timetable_edit')
                                        <span class="badge" style="background:#f7941d">Timetable Edit Request</span>
                                    @elseif($request->type === 'participant_edit')
                                        <span class="badge bg-purple text-white" style="background:#6f42c1">Participant Edit</span>
                                    @elseif($request->type === 'participant')
                                        <span class="badge bg-secondary text-white">Participant Submission</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $request->type)) }}</span>
                                    @endif
                                </td>
                                <td>{{ $request->center->center_name ?? 'Unknown Center' }}</td>
                                <td>
                                    @if(in_array($request->type, ['timetable', 'timetable_edit']) && $request->timetable)
                                        <div class="small">
                                            @if($request->type === 'timetable_edit')
                                                <p class="mb-1 text-warning fw-semibold"><i class="bi bi-pencil-square me-1"></i>Coordinator is requesting to edit this session.</p>
                                            @endif
                                            <strong>Batch:</strong> {{ $request->timetable->batch->course->course_name ?? 'N/A' }} — {{ $request->timetable->batch->batch_name ?? 'N/A' }}<br>
                                            <strong>Topic:</strong> {{ $request->timetable->topic_details }}<br>
                                            <strong>Date:</strong> {{ \Carbon\Carbon::parse($request->timetable->date)->format('d M Y') }} ({{ date('h:i A', strtotime($request->timetable->start_time)) }} – {{ date('h:i A', strtotime($request->timetable->end_time)) }})
                                        </div>
                                    @elseif(in_array($request->type, ['participant', 'participant_edit']) && $request->participant)
                                        <div class="small">
                                            @if($request->type === 'participant_edit')
                                                <p class="mb-1 text-warning fw-semibold"><i class="bi bi-pencil-square me-1"></i>Coordinator is requesting to edit this profile.</p>
                                            @endif
                                            <strong>Participant:</strong> {{ $request->participant->name }}<br>
                                            <strong>Aadhaar:</strong> XXXX-XXXX-{{ substr($request->participant->aadhaar_number, -4) }}<br>
                                            <a href="{{ route('participants.show', $request->participant->id) }}" target="_blank" class="text-decoration-none text-primary">View Profile <i class="bi bi-box-arrow-up-right"></i></a>
                                        </div>
                                    @else
                                        <span class="text-muted">No details available (Ref: #{{ $request->reference_id }})</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $request->status === 'Pending' ? 'warning text-dark' : ($request->status === 'Approved' ? 'success' : 'danger') }}">
                                        {{ $request->status }}
                                    </span>
                                </td>
                                <td>{{ $request->created_at->format('d M Y, h:i A') }}</td>
                                <td>
                                    @if($request->status === 'Pending')
                                        <form action="{{ route('approvals.approve', $request->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-success" title="Approve">
                                                <i class="bi bi-check-lg"></i>
                                            </button>
                                        </form>
                                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $request->id }}" title="Reject">
                                            <i class="bi bi-x-lg"></i>
                                        </button>

                                        <!-- Reject Modal -->
                                        <div class="modal fade" id="rejectModal{{ $request->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <form action="{{ route('approvals.reject', $request->id) }}" method="POST" class="modal-content">
                                                    @csrf
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Reject Request #{{ $request->id }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label">Rejection Remarks</label>
                                                            <textarea name="remarks" class="form-control" rows="3" required placeholder="Provide a reason for rejection..."></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-danger">Reject</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    @else
                                        @if($request->remarks)
                                            <button class="btn btn-sm btn-link p-0 text-muted" data-bs-toggle="tooltip" title="{{ $request->remarks }}">
                                                <i class="bi bi-info-circle"></i>
                                            </button>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">No approval requests found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($requests->hasPages())
                <div class="card-footer bg-white pt-3 pb-0 border-top">
                    {{ $requests->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    });
</script>
@endpush
