@extends('layouts.app')
@section('title', 'Edit Course')

@section('content')
<div class="page-header">
    <div>
        <h1><i class="bi bi-book me-2"></i>Edit Course</h1>
        <p><a href="{{ route('courses.index') }}" class="text-muted">Course Master</a> / {{ $course->course_name }}</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><h6 class="mb-0">Edit — {{ $course->course_name }}</h6></div>
            <div class="card-body">
                <form method="POST" action="{{ route('courses.update', $course) }}">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Course Name <span class="required-star">*</span></label>
                        <input type="text" name="course_name" class="form-control @error('course_name') is-invalid @enderror"
                            value="{{ old('course_name', $course->course_name) }}" required>
                        @error('course_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description', $course->description) }}</textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-primary-custom"><i class="bi bi-check-lg"></i> Save Changes</button>
                        <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
