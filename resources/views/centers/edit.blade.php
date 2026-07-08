@extends('layouts.app')
@section('title', 'Edit Center')

@section('content')
<div class="page-header">
    <div>
        <h1><i class="bi bi-building me i-2"></i>Edit Center</h1>
        <p><a href="{{ route('centers.index') }}" class="text-muted">Centers</a> / {{ $center->center_name }}</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header"><h6 class="mb-0">Edit — {{ $center->center_name }}</h6></div>
            <div class="card-body">
                <form method="POST" action="{{ route('centers.update', $center) }}">
                    @csrf @method('PUT')

                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Center Name <span class="required-star">*</span></label>
                            <input type="text" name="center_name" class="form-control @error('center_name') is-invalid @enderror"
                                value="{{ old('center_name', $center->center_name) }}" required>
                            @error('center_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Center Code <span class="required-star">*</span></label>
                            <input type="text" name="center_code" class="form-control @error('center_code') is-invalid @enderror"
                                value="{{ old('center_code', $center->center_code) }}" style="text-transform:uppercase" required>
                            @error('center_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Government Building Name</label>
                        <input type="text" name="building_name" class="form-control"
                            value="{{ old('building_name', $center->building_name) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control" rows="2">{{ old('address', $center->address) }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Village</label>
                            <input type="text" name="village" class="form-control" value="{{ old('village', $center->village) }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Block</label>
                            <input type="text" name="block" class="form-control" value="{{ old('block', $center->block) }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">District</label>
                            <input type="text" name="district" class="form-control" value="{{ old('district', $center->district) }}" readonly>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-primary-custom"><i class="bi bi-check-lg"></i> Save Changes</button>
                        <a href="{{ route('centers.show', $center) }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
