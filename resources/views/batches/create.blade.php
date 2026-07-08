@extends('layouts.app')
@section('title', 'Create Batch')

@section('content')
<div class="page-header">
    <div>
        <h1><i class="bi bi-collection me-2"></i>Create Batch</h1>
        <p><a href="{{ route('batches.index') }}" class="text-muted">Batches</a> / Create</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><h6 class="mb-0">New Batch Details</h6></div>
            <div class="card-body">
                @if(!auth()->user()->center_id)
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    You are not assigned to any center. Please contact the District Admin.
                </div>
                @else
                <form method="POST" action="{{ route('batches.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Course <span class="required-star">*</span></label>
                        <select name="course_id" class="form-select @error('course_id') is-invalid @enderror" required>
                            <option value="">Select Course</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                    {{ $course->course_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('course_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Batch Name <span class="required-star">*</span></label>
                        <input type="text" name="batch_name" class="form-control @error('batch_name') is-invalid @enderror"
                            value="{{ old('batch_name') }}" placeholder="e.g. Morning Batch — July 2026" required>
                        @error('batch_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Start Date <span class="required-star">*</span></label>
                            <input type="date" name="start_date" class="form-control @error('start_date') is-invalid @enderror"
                                value="{{ old('start_date') }}" min="{{ now()->format('Y-m-d') }}" required>
                            @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">End Date <span class="required-star">*</span></label>
                            <input type="date" name="end_date" class="form-control @error('end_date') is-invalid @enderror"
                                value="{{ old('end_date') }}" required>
                            @error('end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="alert alert-info small">
                        <i class="bi bi-info-circle me-1"></i>
                        Batch capacity is fixed at <strong>25 participants</strong> as per Mission Samarthya guidelines.
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-primary-custom"><i class="bi bi-check-lg"></i> Create Batch</button>
                        <a href="{{ route('batches.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
