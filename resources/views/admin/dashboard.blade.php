@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <h4 class="mb-4 text-primary fw-bold">{{ __('Admin Dashboard') }}</h4>

            <div class="row mb-4">
                <!-- Doctors Card -->
                <div class="col-md-3">
                    <div class="card shadow-sm border-0 bg-primary text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-white-50 text-uppercase mb-1">Total Doctors</h6>
                                    <h2 class="mb-0 fw-bold">{{ $totalDoctors }}</h2>
                                </div>
                                <i class="bi bi-person-badge fs-1 opacity-50"></i>
                            </div>
                        </div>
                        <div class="card-footer bg-primary border-0 pt-0">
                            <a href="{{ route('doctors.index') }}" class="text-white text-decoration-none small">Manage Doctors &rarr;</a>
                        </div>
                    </div>
                </div>

                <!-- Departments Card -->
                <div class="col-md-3">
                    <div class="card shadow-sm border-0 bg-success text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-white-50 text-uppercase mb-1">Departments</h6>
                                    <h2 class="mb-0 fw-bold">{{ $totalDepartments }}</h2>
                                </div>
                                <i class="bi bi-hospital fs-1 opacity-50"></i>
                            </div>
                        </div>
                        <div class="card-footer bg-success border-0 pt-0">
                            <a href="{{ route('departments.index') }}" class="text-white text-decoration-none small">Manage Departments &rarr;</a>
                        </div>
                    </div>
                </div>

                <!-- Patients Card -->
                <div class="col-md-3">
                    <div class="card shadow-sm border-0 bg-info text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-white-50 text-uppercase mb-1">Total Patients</h6>
                                    <h2 class="mb-0 fw-bold">{{ $totalPatients }}</h2>
                                </div>
                                <i class="bi bi-people fs-1 opacity-50"></i>
                            </div>
                        </div>
                        <div class="card-footer bg-info border-0 pt-0">
                            <a href="{{ route('patients.index') }}" class="text-white text-decoration-none small">View Patients &rarr;</a>
                        </div>
                    </div>
                </div>

                <!-- Appointments Card -->
                <div class="col-md-3">
                    <div class="card shadow-sm border-0 bg-warning text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-white-50 text-uppercase mb-1">Appointments</h6>
                                    <h2 class="mb-0 fw-bold">{{ $totalAppointments }}</h2>
                                </div>
                                <i class="bi bi-calendar-check fs-1 opacity-50"></i>
                            </div>
                        </div>
                        <div class="card-footer bg-warning border-0 pt-0">
                            <a href="{{ route('appointments.index') }}" class="text-white text-decoration-none small">Manage Appointments &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 text-dark font-weight-bold">{{ __('Recent Activity') }}</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">System activity logs and recent bookings will appear here.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
