<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\User::where('name', 'like', '%Maya%')->orWhere('id', 5)->first();

if ($user) {
    $user->name = 'Dr. Maya Cassin';
    $user->email = 'maya@example.com';
    $user->password = Hash::make('password'); // Ensure password is 'password'
    $user->save();
    echo "Updated Maya: {$user->name} ({$user->email})\n";
} else {
    echo "Maya user not found!\n";
}
