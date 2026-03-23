@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 text-primary font-weight-bold">{{ __('My Schedule') }}</h5>
                    <a href="{{ route('schedules.create') }}" class="btn btn-primary btn-sm rounded-pill px-4">{{ __('Add Time Slot') }}</a>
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
                                    <th class="border-top-0 py-3 ps-4">Day</th>
                                    <th class="border-top-0 py-3">Start Time</th>
                                    <th class="border-top-0 py-3">End Time</th>
                                    <th class="border-top-0 py-3">Status</th>
                                    <th class="border-top-0 py-3 text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($schedules as $schedule)
                                    <tr>
                                        <td class="ps-4 fw-bold">{{ $schedule->day }}</td>
                                        <td>{{ \Carbon\Carbon::parse($schedule->start_time)->format('h:i A') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($schedule->end_time)->format('h:i A') }}</td>
                                        <td>
                                            @if($schedule->is_available)
                                                <span class="badge bg-success">Available</span>
                                            @else
                                                <span class="badge bg-secondary">Unavailable</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-4">
                                            <a href="{{ route('schedules.edit', $schedule) }}" class="btn btn-sm btn-outline-secondary me-1">Edit</a>
                                            <form action="{{ route('schedules.destroy', $schedule) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">No schedules found. Add your availability.</td>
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
