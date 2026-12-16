<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$registrations = \App\Models\Registration::with('batch')->get();
foreach ($registrations as $reg) {
    if (empty($reg->method) || empty($reg->level)) {
        if ($reg->batch) {
            $reg->method = $reg->batch->method;
            $reg->level = $reg->batch->level;
            $reg->save();
            echo "Updated registration {$reg->id} with method: {$reg->method}\n";
        }
    }
}
echo "Done.\n";
