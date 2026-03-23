@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="text-primary fw-bold">{{ __('Registered Patients') }}</h4>
                <div class="d-flex align-items-center gap-3">
                    <form action="{{ route('patients.index') }}" method="GET" class="d-flex align-items-center">
                        <label for="doctor_id" class="me-2 text-muted mb-0 text-nowrap">Filter by Doctor:</label>
                        <select name="doctor_id" id="doctor_id" class="form-select form-select-sm shadow-sm" style="min-width: 200px;" onchange="this.form.submit()">
                            <option value="">All Patients</option>
                            @foreach($doctors as $doctor)
                                <option value="{{ $doctor->id }}" {{ (isset($doctorId) && $doctorId == $doctor->id) ? 'selected' : '' }}>
                                    {{ $doctor->user->name }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary btn-sm text-nowrap">&larr; Back to Dashboard</a>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Doctor Name</th>
                                    <th>Registered On</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($patients as $patient)
                                    <tr>
                                        <td class="ps-4 fw-bold">
                                            <div class="d-flex align-items-center">
                                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                    <i class="bi bi-person text-secondary"></i>
                                                </div>
                                                {{ $patient->name }}
                                            </div>
                                        </td>
                                        <td>{{ $patient->email }}</td>
                                        <td>{{ $patient->phone ?? 'N/A' }}</td>
                                        <td>
                                            @if($patient->appointments->isNotEmpty())
                                                {{ $patient->appointments->first()->doctor->user->name ?? 'N/A' }}
                                            @else
                                                <span class="text-muted">None</span>
                                            @endif
                                        </td>
                                        <td>{{ $patient->created_at->format('M d, Y') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">No patients found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 py-3">
                    {{ $patients->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
