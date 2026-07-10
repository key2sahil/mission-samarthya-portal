@extends('layouts.app')
@section('title', 'Course Master')

@section('content')
<div class="page-header">
    <div>
        <h1><i class="bi bi-book me-2"></i>Course Master</h1>
        <p>Manage approved courses for Mission Samarthya Centers</p>
    </div>
    <a href="{{ route('courses.create') }}" class="btn-primary-custom">
        <i class="bi bi-plus-lg"></i> Add Course
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th>#</th><th>Course Name</th><th>Description</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse($courses as $course)
                    <tr>
                        <td class="text-muted">{{ $courses->firstItem() + $loop->index }}</td>
                        <td class="fw-500">{{ $course->course_name }}</td>
                        <td class="text-muted small">{{ Str::limit($course->description, 80) ?? '—' }}</td>
                        <td>
                            <span class="badge {{ $course->status === 'active' ? 'bg-success' : 'bg-secondary' }} badge-status">
                                {{ ucfirst($course->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-outline-primary btn-sm-action" title="Edit"><i class="bi bi-pencil"></i></a>
                                @if($course->status === 'active')
                                    <form method="POST" action="{{ route('courses.deactivate', $course) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-warning btn-sm-action" title="Deactivate" onclick="confirmSwal(event, 'Deactivate this course?', this)">
                                            <i class="bi bi-pause-circle"></i>
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('courses.activate', $course) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-success btn-sm-action" title="Activate">
                                            <i class="bi bi-play-circle"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-4 text-muted">No courses found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($courses->hasPages())
    <div class="card-body border-top">{{ $courses->links() }}</div>
    @endif
</div>
@endsection
