@extends('layouts.app')
@section('title', 'Batch Enrollments')

@section('content')
<div class="page-header">
    <div>
        <h1><i class="bi bi-person-lines-fill me-2"></i>Batch Enrollments</h1>
        <p>Assign approved participants to active or draft batches.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Batch Selection Column -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header bg-white pb-0 border-0">
                <h6 class="mb-0 text-muted text-uppercase small fw-bold">Select a Batch</h6>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    @forelse($batches as $b)
                        <a href="{{ route('enrollments.index', ['batch_id' => $b->id]) }}" 
                           class="list-group-item list-group-item-action d-flex justify-content-between align-items-center rounded border mb-2 {{ optional($selectedBatch)->id == $b->id ? 'active border-primary' : '' }}">
                            <div>
                                <div class="fw-bold">{{ $b->batch_name }}</div>
                                <div class="small text-{{ optional($selectedBatch)->id == $b->id ? 'white-50' : 'muted' }}">{{ $b->course->course_name }}</div>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-{{ optional($selectedBatch)->id == $b->id ? 'light text-primary' : 'secondary' }} rounded-pill">
                                    {{ $b->enrollments_count }}/{{ \App\Models\Batch::getMaxCapacity() }}
                                </span>
                                <div style="font-size: 0.7rem;" class="mt-1 text-uppercase text-{{ optional($selectedBatch)->id == $b->id ? 'white-50' : 'muted' }}">{{ $b->status }}</div>
                            </div>
                        </a>
                    @empty
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3 mb-2 d-block"></i>
                            No active or draft batches available.<br>
                            <a href="{{ route('batches.create') }}" class="btn btn-sm btn-outline-primary mt-2">Create Batch</a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Enrollment Management Column -->
    <div class="col-lg-8">
        @if($selectedBatch)
            @php
                $maxBatchCapacity = \App\Models\Batch::getMaxCapacity();
                $totalEnrolledCount = ($enrollments instanceof \Illuminate\Pagination\LengthAwarePaginator) ? $enrollments->total() : count($enrollments);
            @endphp
            <!-- Currently Enrolled -->
            <div class="card mb-4 border-success">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0"><i class="bi bi-people-fill me-2"></i>Enrolled Participants</h6>
                    <span class="badge bg-white text-success rounded-pill">{{ $totalEnrolledCount }}/{{ $maxBatchCapacity }} Enrolled</span>
                </div>
                <div class="card-body p-0">
                    @if(count($enrollments) > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Participant</th>
                                        <th>Aadhaar</th>
                                        <th>Enrolled On</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($enrollments as $enrollment)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="{{ asset('storage/' . $enrollment->participant->photo_path) }}" class="rounded-circle me-2" width="32" height="32" style="object-fit: cover;">
                                                    <div>
                                                        <div class="fw-bold">{{ $enrollment->participant->name }}</div>
                                                        <div class="small text-muted">{{ $enrollment->participant->mobile_number }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>XXXX-XXXX-{{ substr($enrollment->participant->aadhaar_number, -4) }}</td>
                                            <td>{{ $enrollment->created_at->format('d M Y') }}</td>
                                            <td class="text-end">
                                                @if($selectedBatch->status === 'draft')
                                                <form action="{{ route('enrollments.destroy', $enrollment->id) }}" method="POST" class="d-inline" onsubmit="confirmSwal(event, 'Remove this participant from the batch?', this)">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Remove">
                                                        <i class="bi bi-person-dash"></i>
                                                    </button>
                                                </form>
                                                @else
                                                <span class="badge bg-light text-muted" title="Cannot remove from active batch"><i class="bi bi-lock-fill"></i> Locked</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        @if(isset($enrollments) && $enrollments instanceof \Illuminate\Pagination\LengthAwarePaginator && $enrollments->hasPages())
                            <div class="card-footer bg-white pt-3 pb-0 border-top">
                                {{ $enrollments->links('pagination::bootstrap-5') }}
                            </div>
                        @endif
                    @else
                        <div class="text-center text-muted py-5">
                            <i class="bi bi-person-x fs-1 mb-2 d-block text-black-50"></i>
                            No participants enrolled in this batch yet.
                        </div>
                    @endif
                </div>
            </div>

            <!-- Available to Enroll -->
            @if($selectedBatch->status === 'draft')
                @if($totalEnrolledCount < $maxBatchCapacity)
                <div class="card border-primary">
                    <form action="{{ route('enrollments.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="batch_id" value="{{ $selectedBatch->id }}">
                        
                        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                            <h6 class="mb-0"><i class="bi bi-person-plus-fill me-2"></i>Available Eligible Participants</h6>
                            <button type="submit" class="btn btn-sm btn-light text-primary fw-bold" id="enrollBtn" disabled>
                                Enroll Selected
                            </button>
                        </div>
                        <div class="card-body p-0">
                            @if(count($eligibleParticipants) > 0)
                                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                                    <table class="table table-hover mb-0 align-middle">
                                        <thead class="table-light sticky-top">
                                            <tr>
                                                <th width="40" class="text-center">
                                                    <input class="form-check-input" type="checkbox" id="selectAll">
                                                </th>
                                                <th>Participant</th>
                                                <th>Aadhaar</th>
                                                <th>Category</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($eligibleParticipants as $p)
                                                <tr>
                                                    <td class="text-center">
                                                        <input class="form-check-input participant-checkbox" type="checkbox" name="participant_ids[]" value="{{ $p->id }}">
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <img src="{{ asset('storage/' . $p->photo_path) }}" class="rounded-circle me-2" width="32" height="32" style="object-fit: cover;">
                                                            <div>
                                                                <div class="fw-bold">{{ $p->name }}</div>
                                                                <div class="small text-muted">{{ $p->gender }} • {{ \Carbon\Carbon::parse($p->dob)->age }} yrs</div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>XXXX-XXXX-{{ substr($p->aadhaar_number, -4) }}</td>
                                                    <td><span class="badge bg-light text-dark">{{ $p->category }}</span></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center text-muted py-5">
                                    <i class="bi bi-emoji-frown fs-1 mb-2 d-block text-black-50"></i>
                                    No eligible (Approved) participants available to enroll.
                                </div>
                            @endif
                        </div>
                    </form>
                </div>
                @else
                <div class="alert alert-warning mb-0">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    This batch has reached its maximum capacity of {{ $maxBatchCapacity }} participants.
                </div>
                @endif
            @else
                <div class="alert alert-info mb-0">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    This batch is already active or completed. You can only enroll participants in Draft batches.
                </div>
            @endif
        @else
            <div class="card h-100 d-flex align-items-center justify-content-center bg-light border-dashed">
                <div class="text-center text-muted py-5">
                    <i class="bi bi-arrow-left-circle fs-1 mb-3 d-block text-secondary"></i>
                    <h5>Select a batch</h5>
                    <p>Choose a batch from the list to manage enrollments.</p>
                </div>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectAll = document.getElementById('selectAll');
        const checkboxes = document.querySelectorAll('.participant-checkbox');
        const enrollBtn = document.getElementById('enrollBtn');
        const currentCount = {{ $selectedBatch ? ($totalEnrolledCount ?? count($enrollments)) : 0 }};
        const maxCapacity = {{ $selectedBatch ? ($maxBatchCapacity ?? \App\Models\Batch::getMaxCapacity()) : \App\Models\Batch::getMaxCapacity() }};
        
        function updateEnrollBtn() {
            if (!enrollBtn) return;
            const checkedCount = document.querySelectorAll('.participant-checkbox:checked').length;
            enrollBtn.disabled = checkedCount === 0;
            enrollBtn.innerHTML = `Enroll Selected (${checkedCount})`;
            
            if (currentCount + checkedCount > maxCapacity) {
                enrollBtn.classList.replace('btn-light', 'btn-danger');
                enrollBtn.classList.replace('text-primary', 'text-white');
                enrollBtn.innerHTML = `Over Capacity! (${currentCount + checkedCount}/${maxCapacity})`;
            } else {
                enrollBtn.classList.replace('btn-danger', 'btn-light');
                enrollBtn.classList.replace('text-white', 'text-primary');
            }
        }
        
        if (selectAll) {
            selectAll.addEventListener('change', function() {
                checkboxes.forEach(cb => cb.checked = this.checked);
                updateEnrollBtn();
            });
        }
        
        checkboxes.forEach(cb => {
            cb.addEventListener('change', function() {
                updateEnrollBtn();
                if (!this.checked && selectAll) {
                    selectAll.checked = false;
                }
            });
        });
    });
</script>
<style>
    .border-dashed { border: 2px dashed #dee2e6; }
</style>
@endpush
@endsection
