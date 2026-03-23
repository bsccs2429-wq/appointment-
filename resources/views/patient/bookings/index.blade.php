@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 text-primary font-weight-bold">{{ __('My Appointments') }}</h5>
                    <a href="{{ route('bookings.create') }}" class="btn btn-primary btn-sm rounded-pill px-4">{{ __('Book New') }}</a>
                </div>

                <div class="card-body p-0">
                    @if (session('status'))
                        <div class="alert alert-success m-3" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-top-0 py-3 ps-4">Doctor</th>
                                    <th class="border-top-0 py-3">Department</th>
                                    <th class="border-top-0 py-3">Date & Time</th>
                                    <th class="border-top-0 py-3">Status</th>
                                    <th class="border-top-0 py-3 text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($appointments as $appointment)
                                    <tr>
                                        <td class="ps-4 fw-bold">
                                            @if($appointment->doctor && $appointment->doctor->user)
                                                {{ $appointment->doctor->user->name }}
                                            @else
                                                <span class="text-muted">Unknown Doctor</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($appointment->doctor && $appointment->doctor->department)
                                                {{ $appointment->doctor->department->name }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            <div>{{ \Carbon\Carbon::parse($appointment->date)->format('M d, Y') }}</div>
                                            <div class="small text-muted">{{ \Carbon\Carbon::parse($appointment->time)->format('h:i A') }}</div>
                                        </td>
                                        <td>
                                            @if($appointment->status == 'confirmed')
                                                <span class="badge bg-success">Confirmed</span>
                                            @elseif($appointment->status == 'pending')
                                                <span class="badge bg-warning text-dark">Pending</span>
                                            @elseif($appointment->status == 'canceled')
                                                <span class="badge bg-danger">Canceled</span>
                                            @elseif($appointment->status == 'completed')
                                                <span class="badge bg-info text-white">Completed</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-4">
                                            @if($appointment->status !== 'canceled' && $appointment->status !== 'completed')
                                                <form action="{{ route('bookings.destroy', $appointment) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to cancel this appointment?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">Cancel</button>
                                                </form>
                                            @else
                                                <span class="text-muted small">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">You have no booking history.</td>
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
