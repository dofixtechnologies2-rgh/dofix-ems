@extends('hrms.layouts.base')

@section('content')
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Employee Profile</h4>
            <a href="{{ route('employee.index') }}" class="btn btn-light btn-sm">
                <i class="fa fa-arrow-left me-1"></i> Back
            </a>
        </div>
        <div class="card-body">
            <div class="row g-4">
                <!-- Photo -->
                <div class="col-md-4 text-center">
                    @if($employee->photo)
                        <img src="{{ asset('storage/photos/' . $employee->photo) }}" 
                             class="img-fluid rounded shadow-sm mb-3" 
                             alt="{{ $employee->name }}">
                    @else
                        <img src="{{ asset('images/default-avatar.png') }}" 
                             class="img-fluid rounded shadow-sm mb-3" 
                             alt="Default Avatar">
                    @endif

                    <h5 class="fw-bold">{{ $employee->name }}</h5>
                    <p class="text-muted mb-1">{{ $employee->position }}</p>
                    <p>
                        @if($employee->status == 1)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </p>
                </div>

                <!-- Details -->
                <div class="col-md-8">
                    <div class="row mb-2">
                        <div class="col-sm-4 fw-semibold">Email:</div>
                        <div class="col-sm-8">{{ $employee->email ?? 'N/A' }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-4 fw-semibold">Phone:</div>
                        <div class="col-sm-8">{{ $employee->phone ?? 'N/A' }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-4 fw-semibold">Department:</div>
                        <div class="col-sm-8">{{ $employee->department ?? 'N/A' }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-4 fw-semibold">Joining Date:</div>
                        <div class="col-sm-8">{{ \Carbon\Carbon::parse($employee->joining_date)->format('d M Y') }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-4 fw-semibold">Current Address:</div>
                        <div class="col-sm-8">{{ $employee->current_address ?? 'N/A' }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-4 fw-semibold">Role:</div>
                        <div class="col-sm-8">{{ $employee->role->name ?? 'N/A' }}</div>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('employee.edit', $employee->id) }}" class="btn btn-warning me-2">
                            <i class="fa fa-edit me-1"></i> Edit
                        </a>
                        <a href="{{ route('employee.index') }}" class="btn btn-secondary">
                            <i class="fa fa-arrow-left me-1"></i> Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
