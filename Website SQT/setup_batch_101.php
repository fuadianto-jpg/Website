<?php
require 'vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Batch;
use App\Models\Registration;
use App\Models\Participant;
use App\Models\User;

$batchId = 101;
$batch = Batch::find($batchId);

if (!$batch) {
    echo "Batch 101 not found.\n";
    exit;
}

echo "Found Batch: " . $batch->method . " (ID: " . $batch->id . ")\n";

// Get current registrations
$registrations = Registration::where('batch_id', $batchId)->get();
echo "Current registrations: " . $registrations->count() . "\n";

// If less than 8, let's create more
if ($registrations->count() < 8) {
    $needed = 8 - $registrations->count();
    echo "Need to add $needed more participants.\n";
    
    // find some participants not in this batch
    $existingParticipantIds = $registrations->pluck('participant_id')->toArray();
    $participantsToAdd = Participant::whereNotIn('id', $existingParticipantIds)->take($needed)->get();
    
    foreach ($participantsToAdd as $p) {
        Registration::create([
            'participant_id' => $p->id,
            'batch_id' => $batchId,
            'method' => $batch->method,
            'level' => $batch->level,
            'status' => 'approved',
            'passing_status' => 'lulus',
            'payment_status' => 'paid',
            'registration_number' => 'REG/' . date('Y') . '/' . str_pad(rand(1000, 9999), 5, '0', STR_PAD_LEFT),
        ]);
        echo "Added Participant " . $p->id . "\n";
    }
}

// Ensure exactly 8 registrations exist and set to lulus
$registrations = Registration::where('batch_id', $batchId)->get();

if ($registrations->count() > 8) {
    // delete excess
    $excess = $registrations->slice(8);
    foreach ($excess as $reg) {
        $reg->delete();
        echo "Deleted excess registration " . $reg->id . "\n";
    }
}

// Refresh registrations
$registrations = Registration::where('batch_id', $batchId)->get();
foreach ($registrations as $reg) {
    $reg->passing_status = 'lulus';
    $reg->save();
}

echo "Done. Batch 101 now has " . Registration::where('batch_id', $batchId)->count() . " registrations, all set to 'lulus'.\n";
