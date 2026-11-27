@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Participant Profile</h2>
        <a href="{{ route('participants.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        @if($participant->photo_path)
                            <img src="{{ Storage::url($participant->photo_path) }}" alt="Photo" class="img-thumbnail rounded" style="width: 200px; height: 200px; object-fit: cover;">
                        @else
                            <div class="bg-light d-inline-flex justify-content-center align-items-center rounded" style="width: 200px; height: 200px;">
                                <i class="bi bi-person text-muted" style="font-size: 5rem;"></i>
                            </div>
                        @endif
                    </div>
                    <h4 class="mb-1">{{ $participant->name }}</h4>
                    <p class="text-muted mb-2">Aadhaar: XXXX-XXXX-{{ substr($participant->aadhaar_number, -4) }}</p>
                    <span class="badge bg-{{ $participant->registration_status === 'Approved' ? 'success' : ($participant->registration_status === 'Submitted' ? 'info' : ($participant->registration_status === 'Rejected' ? 'danger' : 'secondary')) }}">
                        {{ $participant->registration_status }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-md-8 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Registration Details</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Gender</div>
                        <div class="col-sm-8">{{ $participant->gender }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Date of Birth</div>
                        <div class="col-sm-8">{{ \Carbon\Carbon::parse($participant->dob)->format('d M Y') }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Mobile Number</div>
                        <div class="col-sm-8">{{ $participant->mobile_number }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Category</div>
                        <div class="col-sm-8">{{ $participant->category }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Educational Qualification</div>
                        <div class="col-sm-8">{{ $participant->educational_qualification }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Current Status</div>
                        <div class="col-sm-8">{{ $participant->current_educational_status }}</div>
                    </div>
                    <hr>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Address</div>
                        <div class="col-sm-8">{{ $participant->address }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Village / Block / District</div>
                        <div class="col-sm-8">{{ $participant->village }}, {{ $participant->block }}, {{ $participant->district }}</div>
                    </div>
                    @if(auth()->user()->isDistrictAdmin())
                    <hr>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Registered At Center</div>
                        <div class="col-sm-8"><strong>{{ $participant->center->center_name ?? 'N/A' }}</strong></div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Academic History --}}
        <div class="col-md-12 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-journal-check me-2"></i>Academic History</h5>
                </div>
                <div class="card-body p-0">
                    @if($participant->enrollments && $participant->enrollments->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Course</th>
                                        <th>Batch</th>
                                        <th>Center</th>
                                        <th>Status</th>
                                        <th>Enrollment Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($participant->enrollments as $enrollment)
                                    <tr>
                                        <td><strong>{{ $enrollment->batch->course->course_name }}</strong></td>
                                        <td>{{ $enrollment->batch->batch_name }}</td>
                                        <td>{{ $enrollment->batch->center->center_name }}</td>
                                        <td>
                                            <span class="badge bg-{{ $enrollment->status === 'Completed' ? 'success' : ($enrollment->status === 'Ongoing' ? 'primary' : 'info') }}">
                                                {{ $enrollment->status }}
                                            </span>
                                        </td>
                                        <td>{{ $enrollment->created_at->format('d M Y') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-4 text-center text-muted">
                            <i class="bi bi-journal-x fs-2 d-block mb-2"></i>
                            No academic history available yet.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
