@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="text-primary fw-bold">{{ __('Patient Dashboard') }}</h4>
                <a href="{{ route('bookings.create') }}" class="btn btn-primary rounded-pill px-4">{{ __('Book Appointment') }}</a>
            </div>

            <div class="row mb-4">
                <div class="col-md-12">
                     <div class="card shadow-sm border-0 bg-light">
                        <div class="card-body p-4 d-flex align-items-center justify-content-between">
                            <div>
                                <h5 class="fw-bold text-dark">Welcome back, {{ Auth::user()->name }}!</h5>
                                <p class="text-muted mb-0">Manage your health and appointments with ease.</p>
                            </div>
                            <i class="bi bi-heart-pulse fs-1 text-primary opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-dark font-weight-bold">{{ __('Recent Appointments') }}</h5>
                    <a href="{{ route('bookings.index') }}" class="small text-decoration-none">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Date</th>
                                    <th>Doctor</th>
                                    <th>Department</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($appointments as $appointment)
                                    <tr>
                                        <td class="ps-4">
                                            <div>{{ \Carbon\Carbon::parse($appointment->date)->format('M d, Y') }}</div>
                                            <div class="small text-muted">{{ \Carbon\Carbon::parse($appointment->time)->format('h:i A') }}</div>
                                        </td>
                                        <td>{{ $appointment->doctor->user->name ?? 'Unknown' }}</td>
                                        <td>{{ $appointment->doctor->department->name ?? '-' }}</td>
                                        <td>
                                            <span class="badge bg-{{ $appointment->status == 'confirmed' ? 'success' : ($appointment->status == 'pending' ? 'warning' : 'secondary') }}">
                                                {{ ucfirst($appointment->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">No appointments found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
