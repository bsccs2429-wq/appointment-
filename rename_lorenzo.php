<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$u = App\Models\User::where('email', 'lorenzo@example.com')->first();
if ($u) {
    $u->name = 'Dr. Lorenzo Runte';
    $u->save();
    echo 'Renamed to: '.$u->name;
} else {
    echo 'User lorenzo@example.com not found.';
}
