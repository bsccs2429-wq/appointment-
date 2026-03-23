@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 text-primary font-weight-bold">{{ __('Doctors') }}</h5>
                    <div>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary btn-sm rounded-pill px-4 me-2">&larr; {{ __('Back to Dashboard') }}</a>
                        <a href="{{ route('doctors.create') }}" class="btn btn-primary btn-sm rounded-pill px-4">{{ __('Add New') }}</a>
                    </div>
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
                                    <th class="border-top-0 py-3 ps-4">Name</th>
                                    <th class="border-top-0 py-3">Department</th>
                                    <th class="border-top-0 py-3">Specialization</th>
                                    <th class="border-top-0 py-3">Experience</th>
                                    <th class="border-top-0 py-3 text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($doctors as $doctor)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar me-2 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                    {{ strtoupper(substr($doctor->user->name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <div class="fw-bold text-dark">{{ $doctor->user->name }}</div>
                                                    <div class="small text-muted">{{ $doctor->user->email }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border">
                                                {{ $doctor->department->name }}
                                            </span>
                                        </td>
                                        <td>{{ $doctor->specialization ?? '-' }}</td>
                                        <td>{{ $doctor->experience_years ? $doctor->experience_years . ' years' : '-' }}</td>
                                        <td class="text-end pe-4">
                                            <a href="{{ route('doctors.edit', $doctor) }}" class="btn btn-sm btn-outline-secondary me-1">Edit</a>
                                            <form action="{{ route('doctors.destroy', $doctor) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure? This will delete the user account as well.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">No doctors found.</td>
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
