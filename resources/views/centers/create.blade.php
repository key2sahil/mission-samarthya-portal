@extends('layouts.app')
@section('title', 'Add Center')

@section('content')
<div class="page-header">
    <div>
        <h1><i class="bi bi-building-add me-2"></i>Add Samarthya Center</h1>
        <p><a href="{{ route('centers.index') }}" class="text-muted">Centers</a> / Create</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header"><h6 class="mb-0">Center Details</h6></div>
            <div class="card-body">
                <form method="POST" action="{{ route('centers.store') }}">
                    @csrf

                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Center Name <span class="required-star">*</span></label>
                            <input type="text" name="center_name" class="form-control @error('center_name') is-invalid @enderror"
                                value="{{ old('center_name') }}" placeholder="e.g. Samarthya Kendra Baran" required>
                            @error('center_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Center Code <span class="required-star">*</span></label>
                            <input type="text" name="center_code" class="form-control @error('center_code') is-invalid @enderror"
                                value="{{ old('center_code') }}" placeholder="e.g. BAR001" maxlength="20" style="text-transform:uppercase" required>
                            @error('center_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Government Building Name</label>
                        <input type="text" name="building_name" class="form-control @error('building_name') is-invalid @enderror"
                            value="{{ old('building_name') }}" placeholder="e.g. Government Higher Secondary School">
                        @error('building_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control @error('address') is-invalid @enderror"
                            rows="2" placeholder="Full address">{{ old('address') }}</textarea>
                        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Village</label>
                            <input type="text" name="village" class="form-control" value="{{ old('village') }}" placeholder="Village name">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Block</label>
                            <input type="text" name="block" class="form-control" value="{{ old('block') }}" placeholder="Block name">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">District</label>
                            <input type="text" name="district" class="form-control" value="{{ old('district', 'Baran') }}" readonly>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-primary-custom">
                            <i class="bi bi-check-lg"></i> Create Center
                        </button>
                        <a href="{{ route('centers.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
