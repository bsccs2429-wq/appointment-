<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\User::find(2); // Dr. Smith
if (! $user || ! $user->doctor) {
    echo "Doctor profile not found for user ID 2.\n";
    exit(1);
}

$doctor = $user->doctor;
echo 'Doctor ID: '.$doctor->id."\n";

$appointments = $doctor->appointments()->with('user')->get();

echo 'Appointments Found: '.$appointments->count()."\n";

foreach ($appointments as $app) {
    echo 'App ID: '.$app->id.' | Status: '.$app->status.' | Patient: '.($app->user ? $app->user->name : 'MISSING USER')."\n";
}
