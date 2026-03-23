<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $departments = \App\Models\Department::orderBy('name')->take(6)->get();
    $doctors = \App\Models\Doctor::with('user', 'department')->take(4)->get();

    return view('welcome', compact('departments', 'doctors'));
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// --- Custom Screenshot Capture Routes ---
Route::get('/capture-patient', function () {
    $appointments = collect(json_decode(json_encode([
        [
            'date' => now()->addDays(2)->format('Y-m-d'),
            'time' => '10:30:00',
            'status' => 'confirmed',
            'notes' => 'Routine checkup',
            'doctor' => [
                'user' => ['name' => 'Dr. Sarah Connor'],
                'department' => ['name' => 'Cardiology']
            ]
        ],
        [
            'date' => now()->addDays(5)->format('Y-m-d'),
            'time' => '14:00:00',
            'status' => 'pending',
            'notes' => 'Follow-up consultation',
            'doctor' => [
                'user' => ['name' => 'Dr. John Smith'],
                'department' => ['name' => 'Neurology']
            ]
        ]
    ])));
    return view('patient.dashboard', compact('appointments'));
});

Route::get('/capture-admin', function () {
    $totalDoctors = 12;
    $totalDepartments = 8;
    $totalPatients = 145;
    $totalAppointments = 42;
    return view('admin.dashboard', compact('totalDoctors', 'totalDepartments', 'totalPatients', 'totalAppointments'));
});

Route::get('/capture-doctor', function () {
    $samplePatient = ['name' => 'Jane Doe'];
    
    $commonAppt = [
        'id' => 1,
        'date' => now()->format('Y-m-d'),
        'time' => '09:00:00',
        'status' => 'confirmed',
        'notes' => 'Annual physical',
        'user' => $samplePatient
    ];
    
    $todaysAppointments = collect(json_decode(json_encode([$commonAppt])));
    
    $pendingAppt = [
        'id' => 2,
        'date' => now()->addDays(1)->format('Y-m-d'),
        'time' => '11:00:00',
        'status' => 'pending',
        'notes' => 'Blood test review',
        'user' => ['name' => 'Mark Taylor']
    ];
    $pendingAppointments = collect(json_decode(json_encode([$pendingAppt])));
    
    $allAppointments = collect(json_decode(json_encode([$commonAppt, $pendingAppt])));
    
    $upcomingAppointments = 5;
    $totalAppointments = 42;
    
    return view('doctor.dashboard', compact('todaysAppointments', 'upcomingAppointments', 'totalAppointments', 'pendingAppointments', 'allAppointments'));
});
// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\AdminController::class, 'index'])->name('admin.dashboard');
    Route::resource('departments', App\Http\Controllers\Admin\DepartmentController::class);
    Route::resource('doctors', App\Http\Controllers\Admin\DoctorController::class);
    Route::resource('patients', App\Http\Controllers\Admin\PatientController::class)->only(['index']);
    Route::resource('appointments', App\Http\Controllers\Admin\AppointmentController::class)->only(['index']);
});

// Doctor Routes
Route::middleware(['auth', 'role:doctor'])->prefix('doctor')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\DoctorController::class, 'index'])->name('doctor.dashboard');
    Route::resource('schedules', App\Http\Controllers\Doctor\ScheduleController::class);
    Route::patch('/appointments/{appointment}', [App\Http\Controllers\DoctorController::class, 'updateStatus'])->name('doctor.appointments.update');
    Route::get('/export-appointments', [App\Http\Controllers\DoctorController::class, 'export'])->name('doctor.appointments.export');
});

// Patient Routes
Route::middleware(['auth', 'role:patient'])->prefix('patient')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\PatientController::class, 'index'])->name('patient.dashboard');
    Route::resource('bookings', App\Http\Controllers\Patient\BookingController::class);
    // Route to get available slots for a specific doctor and date
    Route::get('/get-slots', [App\Http\Controllers\Patient\BookingController::class, 'getSlots'])->name('get.slots');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
