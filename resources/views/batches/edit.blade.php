@extends('layouts.app')
@section('title', 'Edit Batch')

@section('content')
<div class="page-header">
    <div>
        <h1><i class="bi bi-collection me-2"></i>Edit Batch</h1>
        <p><a href="{{ route('batches.index') }}" class="text-muted">Batches</a> / {{ $batch->batch_name }}</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><h6 class="mb-0">Edit Batch</h6></div>
            <div class="card-body">
                <form method="POST" action="{{ route('batches.update', $batch) }}">
                    @csrf @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Course <span class="required-star">*</span></label>
                        <select name="course_id" class="form-select @error('course_id') is-invalid @enderror" required>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}" {{ old('course_id', $batch->course_id) == $course->id ? 'selected' : '' }}>
                                    {{ $course->course_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('course_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Batch Name <span class="required-star">*</span></label>
                        <input type="text" name="batch_name" class="form-control @error('batch_name') is-invalid @enderror"
                            value="{{ old('batch_name', $batch->batch_name) }}" required>
                        @error('batch_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Start Date <span class="required-star">*</span></label>
                            <input type="date" name="start_date" class="form-control @error('start_date') is-invalid @enderror"
                                value="{{ old('start_date', $batch->start_date?->format('Y-m-d')) }}" required>
                            @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">End Date <span class="required-star">*</span></label>
                            <input type="date" name="end_date" class="form-control @error('end_date') is-invalid @enderror"
                                value="{{ old('end_date', $batch->end_date?->format('Y-m-d')) }}" required>
                            @error('end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-primary-custom"><i class="bi bi-check-lg"></i> Save Changes</button>
                        <a href="{{ route('batches.show', $batch) }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
