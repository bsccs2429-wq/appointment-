<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\User::where('email', 'zhoppe@example.net')->first();

if ($user) {
    $user->email = 'lorenzo@example.com';
    $user->save();
    echo "Updated email for {$user->name} to: {$user->email}\n";
} else {
    $user = App\Models\User::where('email', 'lorenzo@example.com')->first();
    if ($user) {
        echo "Email already updated to: {$user->email}\n";
    } else {
        echo "User not found.\n";
    }
}
