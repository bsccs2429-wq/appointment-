<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$users = App\Models\User::where('name', 'like', '%Maya%')
    ->orWhere('email', 'like', '%maya%')
    ->get();

if ($users->count() > 0) {
    echo "Found users matching 'Maya':\n";
    foreach ($users as $u) {
        echo " - {$u->name} ({$u->email}) [ID: {$u->id}]\n";
    }
} else {
    echo "No users found matching 'Maya'.\n";
}

echo "\nAll Doctors:\n";
$doctors = App\Models\Doctor::with('user')->get();
foreach ($doctors as $d) {
    if ($d->user) {
        echo " - {$d->user->name} ({$d->user->email}) [ID: {$d->id}]\n";
    }
}
