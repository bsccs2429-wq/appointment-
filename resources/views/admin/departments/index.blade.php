@extends('layouts.app')

<style>
    .dept-icon-box {
        width: 64px;
        height: 64px;
        font-size: 2.2rem;
        background: #ffffff;
        border: 1px solid rgba(0,0,0,0.06);
        border-radius: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06), inset 0 0 0 1px rgba(255,255,255,0.5);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        user-select: none;
        margin: 4px;
    }

    tr:hover .dept-icon-box {
        transform: translateY(-4px) scale(1.04);
        box-shadow: 0 12px 25px rgba(0,0,0,0.12), inset 0 0 0 1px rgba(255,255,255,0.8);
        border: 1px solid rgba(0,0,0,0.04);
    }
</style>

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 text-primary font-weight-bold">{{ __('Departments') }}</h5>
                    <div>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary btn-sm rounded-pill px-4 me-2">&larr; {{ __('Back to Dashboard') }}</a>
                        <a href="{{ route('departments.create') }}" class="btn btn-primary btn-sm rounded-pill px-4">{{ __('Add New') }}</a>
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
                                    <th class="border-top-0 py-3 ps-4">Image</th>
                                    <th class="border-top-0 py-3">Name</th>
                                    <th class="border-top-0 py-3">Description</th>
                                    <th class="border-top-0 py-3 text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($departments as $department)
                                    <tr>
                                        <td class="ps-4">
                                            @php
                                                $deptIcons = [
                                                    'cardiology' => '❤️', 'neurology' => '🧠',
                                                    'pediatrics' => '👶', 'orthopedics' => '🦴',
                                                    'dermatology' => '🩺', 'general surgery' => '🔬',
                                                    'ophthalmology' => '👁️', 'gynecology' => '🌸',
                                                    'psychiatry' => '💭', 'radiology' => '📡',
                                                    'oncology' => '🎗️', 'urology' => '💧',
                                                    'gastroenterology' => '🫁', 'endocrinology' => '⚗️',
                                                    'nephrology' => '🫘', 'pulmonology' => '🌬️',
                                                ];
                                                $icon = $deptIcons[strtolower($department->name)] ?? '🏥';
                                            @endphp
                                            <div class="dept-icon-box">
                                                {{ $icon }}
                                            </div>
                                        </td>
                                        <td class="fw-bold text-dark">{{ $department->name }}</td>
                                        <td class="text-muted">{{ Str::limit($department->description, 50) }}</td>
                                        <td class="text-end pe-4">
                                            <a href="{{ route('departments.edit', $department) }}" class="btn btn-sm btn-outline-secondary me-1">Edit</a>
                                            <form action="{{ route('departments.destroy', $department) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">No departments found.</td>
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
