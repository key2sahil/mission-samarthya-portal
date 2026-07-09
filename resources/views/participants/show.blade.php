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
                    <span class="badge bg-{{ $participant->registration_status === 'Submitted' ? 'success' : 'secondary' }}">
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
    </div>
</div>
@endsection
