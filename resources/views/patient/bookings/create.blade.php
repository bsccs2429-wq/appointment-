@extends('layouts.app')

@section('content')
<style>
    .booking-wrapper {
        background: linear-gradient(135deg, #f0f4ff 0%, #e8f5f5 100%);
        min-height: 80vh;
        padding: 2rem 0;
    }

    .booking-card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        overflow: hidden;
    }

    .booking-card .card-header {
        background: linear-gradient(135deg, #1a73e8, #0d47a1);
        padding: 1.75rem 2rem;
        border: none;
    }

    .booking-card .card-header h5 {
        color: white;
        font-size: 1.4rem;
        font-weight: 700;
        margin: 0;
        letter-spacing: 0.3px;
    }

    .booking-card .card-body {
        padding: 2rem;
    }

    .section-label {
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        color: #1a73e8;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .section-label::after {
        content: '';
        flex: 1;
        height: 1px;
        background: linear-gradient(to right, #1a73e8, transparent);
    }

    /* Department Cards */
    .dept-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
        gap: 0.75rem;
    }

    .dept-card {
        border: 2px solid #e8edf5;
        border-radius: 14px;
        padding: 1rem 0.5rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.25s ease;
        background: #fff;
        user-select: none;
    }

    .dept-card:hover {
        border-color: #1a73e8;
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(26,115,232,0.15);
    }

    .dept-card.selected {
        border-color: #1a73e8;
        background: linear-gradient(135deg, #e8f0fe, #f0f4ff);
        box-shadow: 0 6px 20px rgba(26,115,232,0.2);
    }

    .dept-card .dept-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: linear-gradient(135deg, #e8f0fe, #c5d8ff);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 0.5rem;
        font-size: 1.4rem;
        transition: transform 0.2s ease;
    }

    .dept-card:hover .dept-icon,
    .dept-card.selected .dept-icon {
        background: linear-gradient(135deg, #1a73e8, #0d47a1);
        transform: scale(1.1);
    }

    .dept-card:hover .dept-icon span,
    .dept-card.selected .dept-icon span {
        filter: brightness(0) invert(1);
    }

    .dept-card .dept-name {
        font-size: 0.78rem;
        font-weight: 600;
        color: #374151;
        line-height: 1.3;
    }

    .dept-card.selected .dept-name {
        color: #1a73e8;
    }

    /* Doctor Select Styling */
    .doctor-select-wrapper {
        position: relative;
    }

    .doctor-select-wrapper select {
        appearance: none;
        -webkit-appearance: none;
        border: 2px solid #e8edf5;
        border-radius: 12px;
        padding: 0.75rem 2.5rem 0.75rem 1rem;
        font-size: 0.9rem;
        transition: border-color 0.2s;
        background-color: #fff;
        width: 100%;
    }

    .doctor-select-wrapper select:focus {
        border-color: #1a73e8;
        outline: none;
        box-shadow: 0 0 0 3px rgba(26,115,232,0.15);
    }

    .doctor-select-wrapper::after {
        content: '▾';
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #6b7280;
        pointer-events: none;
        font-size: 1rem;
    }

    /* Date input */
    .date-input {
        border: 2px solid #e8edf5;
        border-radius: 12px;
        padding: 0.75rem 1rem;
        font-size: 0.9rem;
        transition: border-color 0.2s;
        width: 100%;
    }

    .date-input:focus {
        border-color: #1a73e8;
        outline: none;
        box-shadow: 0 0 0 3px rgba(26,115,232,0.15);
    }

    /* Time Slots */
    .slot-btn {
        border-radius: 10px;
        padding: 0.5rem 1rem;
        font-size: 0.82rem;
        font-weight: 600;
        border: 2px solid #1a73e8;
        color: #1a73e8;
        background: white;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .slot-btn:hover {
        background: #e8f0fe;
        transform: translateY(-1px);
    }

    .slot-btn.selected-slot {
        background: linear-gradient(135deg, #1a73e8, #0d47a1);
        color: white;
        border-color: transparent;
        box-shadow: 0 4px 12px rgba(26,115,232,0.35);
        transform: translateY(-2px);
    }

    /* Notes */
    .notes-textarea {
        border: 2px solid #e8edf5;
        border-radius: 12px;
        padding: 0.75rem 1rem;
        font-size: 0.9rem;
        resize: vertical;
        width: 100%;
        transition: border-color 0.2s;
    }

    .notes-textarea:focus {
        border-color: #1a73e8;
        outline: none;
        box-shadow: 0 0 0 3px rgba(26,115,232,0.15);
    }

    /* Buttons */
    .btn-confirm {
        background: linear-gradient(135deg, #1a73e8, #0d47a1);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 0.75rem 2rem;
        font-weight: 700;
        font-size: 0.95rem;
        transition: all 0.25s ease;
        box-shadow: 0 4px 15px rgba(26,115,232,0.35);
    }

    .btn-confirm:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(26,115,232,0.45);
        color: white;
    }

    .btn-cancel {
        background: white;
        color: #6b7280;
        border: 2px solid #e8edf5;
        border-radius: 12px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.2s ease;
    }

    .btn-cancel:hover {
        border-color: #9ca3af;
        color: #374151;
    }

    .form-step {
        background: #f8faff;
        border-radius: 16px;
        padding: 1.25rem;
        margin-bottom: 1.5rem;
        border: 1px solid #e8edf5;
    }
</style>

<div class="booking-wrapper">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card booking-card">
                <div class="card-header">
                    <h5><i class="bi bi-calendar2-plus me-2"></i>{{ __('Book an Appointment') }}</h5>
                </div>

                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger rounded-3 mb-3">
                            <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('bookings.store') }}">
                        @csrf
                        <input type="hidden" name="department_id" id="department_id_input">

                        {{-- Step 1: Department --}}
                        <div class="form-step">
                            <div class="section-label">
                                <span>Step 1</span> Choose Department
                            </div>
                            <div class="dept-grid" id="dept-grid">
                                @foreach($departments as $department)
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
                                <div class="dept-card" onclick="selectDept({{ $department->id }}, this)" data-dept-id="{{ $department->id }}">
                                    <div class="dept-icon">
                                        <span>{{ $icon }}</span>
                                    </div>
                                    <div class="dept-name">{{ $department->name }}</div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Step 2: Doctor --}}
                        <div class="form-step">
                            <div class="section-label">
                                <span>Step 2</span> Choose Doctor
                            </div>
                            <div class="doctor-select-wrapper">
                                <select id="doctor_id" name="doctor_id" required onchange="resetSlots()">
                                    <option value="">Select a department first</option>
                                </select>
                            </div>
                            @error('doctor_id')
                                <span class="text-danger small mt-1 d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Step 3: Date & Time --}}
                        <div class="form-step">
                            <div class="section-label">
                                <span>Step 3</span> Select Date & Time
                            </div>
                            <div class="mb-3">
                                <label for="date" class="form-label text-muted small fw-semibold">Preferred Date</label>
                                <input id="date" type="date" class="date-input" name="date" min="{{ date('Y-m-d') }}" onchange="fetchSlots()" required>
                                @error('date')
                                    <span class="text-danger small mt-1 d-block">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label class="form-label text-muted small fw-semibold">Available Time Slots</label>
                                <div id="slots-container" class="d-flex flex-wrap gap-2">
                                    <span class="text-muted small">Select a doctor and date to see available slots.</span>
                                </div>
                                <input type="hidden" name="time" id="selected_time" required>
                                @error('time')
                                    <span class="d-block text-danger small mt-1">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- Step 4: Notes --}}
                        <div class="form-step">
                            <div class="section-label">
                                <span>Step 4</span> Add Notes (Optional)
                            </div>
                            <textarea id="notes" class="notes-textarea" name="notes" rows="3" placeholder="Briefly describe your reason for the visit or any symptoms..."></textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('bookings.index') }}" class="btn-cancel">Cancel</a>
                            <button type="submit" class="btn-confirm">
                                <i class="bi bi-check-circle me-1"></i> Confirm Booking
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<script>
    const departments = @json($departments);

    function selectDept(deptId, el) {
        // Deselect all
        document.querySelectorAll('.dept-card').forEach(c => c.classList.remove('selected'));
        el.classList.add('selected');
        document.getElementById('department_id_input').value = deptId;

        // Populate doctors
        const doctorSelect = document.getElementById('doctor_id');
        doctorSelect.innerHTML = '<option value="">Select Doctor</option>';
        resetSlots();

        const dept = departments.find(d => d.id == deptId);
        if (dept && dept.doctors) {
            dept.doctors.forEach(doctor => {
                const option = document.createElement('option');
                option.value = doctor.id;
                option.textContent = doctor.user.name + (doctor.specialization ? ' (' + doctor.specialization + ')' : '');
                doctorSelect.appendChild(option);
            });
        }
    }

    function resetSlots() {
        document.getElementById('slots-container').innerHTML = '<span class="text-muted small">Select a doctor and date to see available slots.</span>';
        document.getElementById('selected_time').value = '';
    }

    function fetchSlots() {
        const doctorId = document.getElementById('doctor_id').value;
        const date = document.getElementById('date').value;
        if (!doctorId || !date) return;

        const container = document.getElementById('slots-container');
        container.innerHTML = '<div class="spinner-border spinner-border-sm text-primary" role="status"></div> <span class="text-muted small ms-1">Loading slots...</span>';

        fetch(`{{ route('get.slots') }}?doctor_id=${doctorId}&date=${date}`)
            .then(response => response.json())
            .then(data => {
                container.innerHTML = '';
                if (data.length === 0) {
                    container.innerHTML = '<span class="text-danger small"><i class="bi bi-exclamation-circle me-1"></i>No available slots for this date.</span>';
                    return;
                }
                data.forEach(slot => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'slot-btn';
                    btn.textContent = slot.display;
                    btn.onclick = function() {
                        document.querySelectorAll('.slot-btn').forEach(b => b.classList.remove('selected-slot'));
                        this.classList.add('selected-slot');
                        document.getElementById('selected_time').value = slot.value;
                    };
                    container.appendChild(btn);
                });
            })
            .catch(() => {
                container.innerHTML = '<span class="text-danger small"><i class="bi bi-wifi-off me-1"></i>Error loading slots. Please try again.</span>';
            });
    }

    // Also fetch slots when doctor changes (if date already selected)
    document.getElementById('doctor_id').addEventListener('change', function() {
        const date = document.getElementById('date').value;
        if (date) fetchSlots();
    });
</script>
@endsection
