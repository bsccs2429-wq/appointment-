@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="text-primary fw-bold">{{ __('Doctor Dashboard') }}</h4>
                <div class="d-flex gap-2">
                    <a href="{{ route('doctor.appointments.export') }}" class="btn btn-success rounded-pill px-4">{{ __('Export to Excel') }}</a>
                    <a href="{{ route('schedules.index') }}" class="btn btn-primary rounded-pill px-4">{{ __('Manage Schedule') }}</a>
                </div>
            </div>


            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @isset($error)
                <div class="alert alert-warning">{{ $error }}</div>
            @else
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card shadow-sm border-0 bg-primary text-white h-100">
                            <div class="card-body">
                                <h6 class="text-white-50 text-uppercase mb-1">Today's Appointments</h6>
                                <h2 class="mb-0 fw-bold">{{ $todaysAppointments->count() }}</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card shadow-sm border-0 bg-info text-white h-100">
                            <div class="card-body">
                                <h6 class="text-white-50 text-uppercase mb-1">Upcoming</h6>
                                <h2 class="mb-0 fw-bold">{{ $upcomingAppointments }}</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card shadow-sm border-0 bg-success text-white h-100">
                            <div class="card-body">
                                <h6 class="text-white-50 text-uppercase mb-1">Total Appointments</h6>
                                <h2 class="mb-0 fw-bold">{{ $totalAppointments }}</h2>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 text-dark font-weight-bold">{{ __('Today\'s Schedule') }}</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 align-middle">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4">Time</th>
                                        <th>Patient</th>
                                        <th>Status</th>
                                        <th>Notes</th>
                                        <th class="text-end pe-4">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($todaysAppointments as $appointment)
                                        <tr>
                                            <td class="ps-4 fw-bold">{{ \Carbon\Carbon::parse($appointment->time)->format('h:i A') }}</td>
                                            <td>{{ $appointment->user->name }}</td>
                                            <td>
                                                <span class="badge bg-{{ $appointment->status == 'confirmed' ? 'success' : ($appointment->status == 'pending' ? 'warning' : 'secondary') }}">
                                                    {{ ucfirst($appointment->status) }}
                                                </span>
                                            </td>
                                            <td>{{ Str::limit($appointment->notes, 30) }}</td>
                                            <td class="text-end pe-4">
                                                <div class="d-flex justify-content-end gap-2">
                                                    @if($appointment->status == 'pending')
                                                        <form action="{{ route('doctor.appointments.update', $appointment) }}" method="POST">
                                                            @csrf
                                                            @method('PATCH')
                                                            <input type="hidden" name="status" value="confirmed">
                                                            <button type="submit" class="btn btn-sm btn-success">Approve</button>
                                                        </form>
                                                        <form action="{{ route('doctor.appointments.update', $appointment) }}" method="POST">
                                                            @csrf
                                                            @method('PATCH')
                                                            <input type="hidden" name="status" value="canceled">
                                                            <button type="submit" class="btn btn-sm btn-danger">Decline</button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-5 text-muted">No appointments for today.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0 mt-5">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 text-primary font-weight-bold">{{ __('Pending Appointments') }}</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 align-middle">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4">Date & Time</th>
                                        <th>Patient</th>
                                        <th>Status</th>
                                        <th>Notes</th>
                                        <th class="text-end pe-4">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($pendingAppointments as $appointment)
                                        <tr>
                                            <td class="ps-4">
                                                <div class="fw-bold">{{ \Carbon\Carbon::parse($appointment->date)->format('M d, Y') }}</div>
                                                <div class="small text-muted">{{ \Carbon\Carbon::parse($appointment->time)->format('h:i A') }}</div>
                                            </td>
                                            <td>{{ $appointment->user->name }}</td>
                                            <td>
                                                <span class="badge bg-warning text-dark">
                                                    {{ ucfirst($appointment->status) }}
                                                </span>
                                            </td>
                                            <td>{{ Str::limit($appointment->notes, 30) }}</td>
                                            <td class="text-end pe-4">
                                                <div class="d-flex justify-content-end gap-2">
                                                    <form action="{{ route('doctor.appointments.update', $appointment) }}" method="POST">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="status" value="confirmed">
                                                        <button type="submit" class="btn btn-sm btn-success">Approve</button>
                                                    </form>
                                                    <form action="{{ route('doctor.appointments.update', $appointment) }}" method="POST">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="status" value="canceled">
                                                        <button type="submit" class="btn btn-sm btn-danger">Decline</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-5 text-muted">No pending appointments.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                </div>

                <div class="card shadow-sm border-0 mt-5">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 text-success font-weight-bold">{{ __('All Appointments') }}</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 align-middle">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-4">Date & Time</th>
                                        <th>Patient</th>
                                        <th>Notes</th>
                                        <th class="text-end pe-4">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($allAppointments as $appointment)
                                        <tr>
                                            <td class="ps-4">
                                                <div class="fw-bold">{{ \Carbon\Carbon::parse($appointment->date)->format('M d, Y') }}</div>
                                                <div class="small text-muted">{{ \Carbon\Carbon::parse($appointment->time)->format('h:i A') }}</div>
                                            </td>
                                            <td>{{ $appointment->user->name }}</td>
                                            <td>{{ Str::limit($appointment->notes, 30) }}</td>
                                            <td class="text-end pe-4">
                                                <span class="badge bg-{{ $appointment->status == 'confirmed' ? 'success' : ($appointment->status == 'pending' ? 'warning text-dark' : 'secondary') }}">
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
            @endisset
        </div>
    </div>
</div>
@endsection
