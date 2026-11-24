@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Participants</h2>
        @if(auth()->user()->isCenterCoordinator())
            <a href="{{ route('participants.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Register New Participant
            </a>
        @endif
    </div>


    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Photo</th>
                            <th>Name & Contact</th>
                            <th>Aadhaar</th>
                            @if(auth()->user()->isDistrictAdmin())
                            <th>Center</th>
                            @endif
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($participants as $p)
                            <tr>
                                <td>
                                    <div class="bg-light rounded overflow-hidden" style="width: 50px; height: 50px;">
                                        @if($p->photo_path)
                                            <img src="{{ Storage::url($p->photo_path) }}" alt="Photo" style="width: 100%; height: 100%; object-fit: cover;">
                                        @else
                                            <div class="d-flex justify-content-center align-items-center h-100 text-muted">
                                                <i class="bi bi-person"></i>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <strong>{{ $p->name }}</strong><br>
                                    <small class="text-muted"><i class="bi bi-telephone"></i> {{ $p->mobile_number }}</small>
                                </td>
                                <td>{{ 'XXXX-XXXX-' . substr($p->aadhaar_number, -4) }}</td>
                                @if(auth()->user()->isDistrictAdmin())
                                <td>{{ $p->center->center_name ?? '-' }}</td>
                                @endif
                                <td>
                                    <span class="badge bg-{{ $p->registration_status === 'Approved' ? 'success' : ($p->registration_status === 'Submitted' ? 'info' : ($p->registration_status === 'Rejected' ? 'danger' : 'secondary')) }}">
                                        {{ $p->registration_status }}
                                        @if($p->registration_status === 'Rejected' && $p->latestRejection)
                                            <i class="bi bi-info-circle ms-1" data-bs-toggle="tooltip" title="Reason: {{ $p->latestRejection->remarks }}" style="cursor: help;"></i>
                                        @endif
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('participants.show', $p->id) }}" class="btn btn-sm btn-outline-info" title="View Profile">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    
                                    @if(auth()->user()->isCenterCoordinator() && ($p->registration_status === 'Draft' || $p->registration_status === 'Rejected'))
                                        <a href="{{ route('participants.edit', $p->id) }}" class="btn btn-sm btn-outline-warning" title="Edit Profile">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    @endif
                                    
                                    @if(auth()->user()->isCenterCoordinator())
                                        @if($p->registration_status === 'Draft' || $p->registration_status === 'Rejected')
                                            <form action="{{ route('participants.submit', $p->id) }}" method="POST" class="d-inline" onsubmit="confirmSwal(event, 'Are you sure you want to lock and submit this profile? You will not be able to edit it later without Admin approval.', this)">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-primary" title="Submit & Lock Profile">
                                                    <i class="bi bi-send"></i>
                                                </button>
                                            </form>
                                        @elseif($p->registration_status === 'Submitted' || $p->registration_status === 'Approved')
                                            <!-- Request Edit Button -->
                                            <form action="{{ route('participants.request-edit', $p->id) }}" method="POST" class="d-inline" onsubmit="confirmSwal(event, 'Request permission to edit this profile from the District Admin?', this)">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-warning" title="Request Edit Permission">
                                                    <i class="bi bi-unlock"></i>
                                                </button>
                                            </form>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->isDistrictAdmin() ? 6 : 5 }}" class="text-center py-4 text-muted">
                                    No participants found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($participants->hasPages())
            <div class="card-body border-top">
                {{ $participants->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
