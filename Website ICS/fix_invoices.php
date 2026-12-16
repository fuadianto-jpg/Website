<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$invoices = \App\Models\Invoice::all();
foreach ($invoices as $invoice) {
    if ($invoice->registration_id > 0) {
        // Find the registration
        $registration = \App\Models\Registration::find($invoice->registration_id);
        if ($registration && !$registration->invoice_id) {
            $registration->invoice_id = $invoice->id;
            $registration->save();
            echo "Updated registration {$registration->id} with invoice_id {$invoice->id}\n";
        }
    }
}
echo "Done.\n";
