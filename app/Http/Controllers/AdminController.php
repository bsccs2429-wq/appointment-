<?php

namespace App\Http\Controllers;

class AdminController extends Controller
{
    public function index()
    {
        $totalDoctors = \App\Models\Doctor::count();
        $totalPatients = \App\Models\User::where('role', 'patient')->count();
        $totalAppointments = \App\Models\Appointment::count();
        $totalDepartments = \App\Models\Department::count();

        return view('admin.dashboard', compact('totalDoctors', 'totalPatients', 'totalAppointments', 'totalDepartments'));
    }
}
