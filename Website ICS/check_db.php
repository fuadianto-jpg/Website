<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = \App\Models\User::where('name', 'Joko Anwar')->first();
if ($user) {
    $registrations = \App\Models\Registration::whereHas('participant', function($q) use ($user) {
        $q->where('user_id', $user->id);
    })->get();
    
    foreach ($registrations as $reg) {
        echo "Reg ID: {$reg->id}, Method: {$reg->method}, Invoice ID: {$reg->invoice_id}\n";
    }
} else {
    echo "User not found\n";
}
