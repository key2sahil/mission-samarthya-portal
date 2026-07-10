@extends('layouts.app')
@section('title', 'Administrative Reports')

@section('content')
<div class="page-header">
    <div>
        <h1><i class="bi bi-file-earmark-spreadsheet me-2"></i>Reports & Analytics</h1>
        <p>Export comprehensive data logs across various portal modules.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Attendance Reports -->
    <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm border-0 border-top border-primary border-4">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-primary bg-opacity-10 text-primary p-3 rounded me-3">
                        <i class="bi bi-camera-video fs-3"></i>
                    </div>
                    <h5 class="card-title mb-0">Daily Attendance</h5>
                </div>
                <p class="text-muted small mb-4">Export detailed daily attendance logs, filtered by center, batch, and date range.</p>
                
                <form action="{{ route('reports.attendance') }}" method="GET" target="_blank">
                    <div class="mb-2">
                        <select class="form-select form-select-sm" name="center_id">
                            <option value="">All Centers</option>
                            @foreach($centers as $c)
                                <option value="{{ $c->id }}">{{ $c->center_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6"><input type="date" class="form-control form-control-sm" name="date_from" placeholder="From"></div>
                        <div class="col-6"><input type="date" class="form-control form-control-sm" name="date_to" placeholder="To"></div>
                    </div>
                    <button type="submit" class="btn btn-outline-primary w-100"><i class="bi bi-download me-2"></i>Export CSV</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Participant Reports -->
    <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm border-0 border-top border-success border-4">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-success bg-opacity-10 text-success p-3 rounded me-3">
                        <i class="bi bi-people fs-3"></i>
                    </div>
                    <h5 class="card-title mb-0">Participants</h5>
                </div>
                <p class="text-muted small mb-4">Extract the full database of registered candidates, filtered by center or enrollment status.</p>
                
                <form action="{{ route('reports.participants') }}" method="GET" target="_blank">
                    <div class="mb-2">
                        <select class="form-select form-select-sm" name="center_id">
                            <option value="">All Centers</option>
                            @foreach($centers as $c)
                                <option value="{{ $c->id }}">{{ $c->center_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <select class="form-select form-select-sm" name="status">
                            <option value="">All Statuses</option>
                            <option value="Approved">Approved</option>
                            <option value="Pending">Pending</option>
                            <option value="Rejected">Rejected</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-outline-success w-100"><i class="bi bi-download me-2"></i>Export CSV</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Approvals Reports -->
    <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm border-0 border-top border-warning border-4">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-warning bg-opacity-10 text-warning p-3 rounded me-3">
                        <i class="bi bi-ui-checks fs-3"></i>
                    </div>
                    <h5 class="card-title mb-0">Approval Requests</h5>
                </div>
                <p class="text-muted small mb-4">Export the history of timetable and participant approval submissions from Center Coordinators.</p>
                
                <form action="{{ route('reports.approvals') }}" method="GET" target="_blank">
                    <div class="mb-2">
                        <select class="form-select form-select-sm" name="center_id">
                            <option value="">All Centers</option>
                            @foreach($centers as $c)
                                <option value="{{ $c->id }}">{{ $c->center_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <select class="form-select form-select-sm" name="status">
                            <option value="">All Statuses</option>
                            <option value="Pending">Pending</option>
                            <option value="Approved">Approved</option>
                            <option value="Rejected">Rejected</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-outline-warning text-dark w-100"><i class="bi bi-download me-2"></i>Export CSV</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Audit Trail Reports -->
    <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm border-0 border-top border-danger border-4">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-danger bg-opacity-10 text-danger p-3 rounded me-3">
                        <i class="bi bi-clock-history fs-3"></i>
                    </div>
                    <h5 class="card-title mb-0">Audit Logs</h5>
                </div>
                <p class="text-muted small mb-4">Export system-wide audit trails detailing user activity, data modifications, and timestamps.</p>
                
                <form action="{{ route('reports.audit') }}" method="GET" target="_blank">
                    <div class="mb-2">
                        <select class="form-select form-select-sm" name="module">
                            <option value="">All Modules</option>
                            <option value="Auth">Authentication</option>
                            <option value="Participant Management">Participants</option>
                            <option value="Center Management">Centers</option>
                            <option value="Batch Management">Batches</option>
                            <option value="Attendance Management">Attendance</option>
                        </select>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6"><input type="date" class="form-control form-control-sm" name="date_from" placeholder="From"></div>
                        <div class="col-6"><input type="date" class="form-control form-control-sm" name="date_to" placeholder="To"></div>
                    </div>
                    <button type="submit" class="btn btn-outline-danger w-100"><i class="bi bi-download me-2"></i>Export CSV</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
