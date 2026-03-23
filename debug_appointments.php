<?php

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\User;

// List all appointments
$appointments = Appointment::with(['doctor.user', 'user'])->get();

echo 'Total Appointments: '.$appointments->count()."\n";
echo "--------------------------------------------------\n";

foreach ($appointments as $appt) {
    echo 'ID: '.$appt->id."\n";
    echo 'Date: '.$appt->date."\n";
    echo 'Time: '.$appt->time."\n";
    echo 'Status: '.$appt->status."\n";
    echo 'Doctor ID (in appointment): '.$appt->doctor_id."\n";
    echo 'Doctor Name: '.($appt->doctor->user->name ?? 'N/A')."\n";
    echo 'Patient Name: '.($appt->user->name ?? 'N/A')."\n";
    echo "--------------------------------------------------\n";
}

// Check logged in user (simulated as the first doctor user found)
$doctorUser = User::where('role', 'doctor')->first();
if ($doctorUser) {
    echo "\nSimulating login as Doctor: ".$doctorUser->name.' (User ID: '.$doctorUser->id.")\n";
    if ($doctorUser->doctor) {
        echo 'Doctor Profile ID: '.$doctorUser->doctor->id."\n";
    } else {
        echo "WARNING: User is a doctor but has no Doctor profile!\n";
    }
} else {
    echo "\nNo doctor user found.\n";
}
