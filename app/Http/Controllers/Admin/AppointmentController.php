<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with(['user', 'doctor.user'])->latest()->paginate(10);

        return view('admin.appointments.index', compact('appointments'));
    }
}
