<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Verify Lorenzo
$lorenzo = App\Models\User::where('email', 'lorenzo@example.com')->first();
if ($lorenzo) {
    echo "Lorenzo User: {$lorenzo->name} ({$lorenzo->email})\n";
} else {
    echo "Lorenzo not found.\n";
}

// Update Cathy
$cathyEmail = 'abe.hodkiewicz@example.org';
$cathy = App\Models\User::where('email', $cathyEmail)->first();

if ($cathy) {
    $cathy->email = 'cathy@example.com';
    $cathy->save();
    echo "Updated email for {$cathy->name} to: {$cathy->email}\n";
} else {
    // Check if already updated
    $cathy = App\Models\User::where('email', 'cathy@example.com')->first();
    if ($cathy) {
        echo "Cathy already updated: {$cathy->name} ({$cathy->email})\n";
    } else {
        echo "Cathy not found with email $cathyEmail.\n";
    }
}
