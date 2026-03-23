<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$doctor = App\Models\User::find(2)->doctor; // Dr. Smith
$patient = App\Models\User::find(1); // Default user (Patient)

if (! $doctor || ! $patient) {
    echo "Doctor or Patient user not found.\n";
    exit(1);
}

$appointment = App\Models\Appointment::create([
    'user_id' => $patient->id,
    'doctor_id' => $doctor->id,
    'date' => now()->addDay()->toDateString(),
    'time' => '10:00:00',
    'status' => 'pending',
    'notes' => 'Test appointment for debugging.',
]);

echo 'Created Appointment ID: '.$appointment->id."\n";
