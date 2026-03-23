<?php

namespace App\Http\Controllers;

use App\Mail\AppointmentStatusUpdated;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class DoctorController extends Controller
{
    public function index()
    {
        $doctor = auth()->user()->doctor;

        if (! $doctor) {
            return view('doctor.dashboard', ['todaysAppointments' => [], 'totalAppointments' => 0, 'upcomingAppointments' => 0, 'error' => 'Profile incomplete.']);
        }

        $todaysAppointments = $doctor->appointments()
            ->with('user')
            ->whereDate('date', today())
            ->orderBy('time')
            ->get();

        $totalAppointments = $doctor->appointments()->count();
        $upcomingAppointments = $doctor->appointments()
            ->whereDate('date', '>=', today())
            ->count();

        $pendingAppointments = $doctor->appointments()
            ->with('user')
            ->where('status', 'pending')
            ->orderBy('date')
            ->orderBy('time')
            ->get();

        $allAppointments = $doctor->appointments()
            ->with('user')
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc')
            ->get();

        return view('doctor.dashboard', compact('todaysAppointments', 'totalAppointments', 'upcomingAppointments', 'pendingAppointments', 'allAppointments'));
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        $request->validate([
            'status' => 'required|in:confirmed,canceled',
        ]);

        // Check if the appointment belongs to the logged-in doctor
        if ($appointment->doctor_id !== auth()->user()->doctor->id) {
            abort(403);
        }

        $appointment->update(['status' => $request->status]);

        // Send email notification to the patient
        Mail::to($appointment->user->email)->send(new AppointmentStatusUpdated($appointment));

        return back()->with('success', 'Appointment status updated successfully.');
    }

    public function export()
    {
        $doctor = auth()->user()->doctor;

        if (! $doctor) {
            return back()->with('error', 'Profile incomplete.');
        }

        $allAppointments = $doctor->appointments()
            ->with('user')
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc')
            ->get();

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename=appointments.csv',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $columns = ['Date', 'Time', 'Doctor Name', 'Patient Name', 'Patient Email', 'Status', 'Notes'];

        $callback = function () use ($allAppointments, $columns, $doctor) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($allAppointments as $appointment) {
                fputcsv($file, [
                    \Carbon\Carbon::parse($appointment->date)->format('Y-m-d'),
                    \Carbon\Carbon::parse($appointment->time)->format('h:i A'),
                    $doctor->user->name,
                    $appointment->user->name,
                    $appointment->user->email,
                    ucfirst($appointment->status),
                    $appointment->notes,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
