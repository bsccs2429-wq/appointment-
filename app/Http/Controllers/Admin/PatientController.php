<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $doctorId = $request->input('doctor_id');

        $patientsQuery = User::where('role', 'patient')
            ->with(['appointments' => function ($query) use ($doctorId) {
                if ($doctorId) {
                    $query->where('doctor_id', $doctorId);
                }
                $query->latest('date')->latest('time');
            }, 'appointments.doctor.user']);

        if ($doctorId) {
            $patientsQuery->whereHas('appointments', function ($query) use ($doctorId) {
                $query->where('doctor_id', $doctorId);
            });
        }

        $patients = $patientsQuery->latest()->paginate(10);

        $doctors = \App\Models\Doctor::with('user')->get();

        return view('admin.patients.index', compact('patients', 'doctors', 'doctorId'));
    }
}
