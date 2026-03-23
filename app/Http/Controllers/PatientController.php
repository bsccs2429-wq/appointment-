<?php

namespace App\Http\Controllers;

class PatientController extends Controller
{
    public function index()
    {
        $appointments = auth()->user()->appointments()
            ->with(['doctor.user', 'doctor.department'])
            ->orderBy('date', 'desc')
            ->take(5)
            ->get();

        return view('patient.dashboard', compact('appointments'));
    }
}
