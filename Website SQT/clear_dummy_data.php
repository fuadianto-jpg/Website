<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

DB::statement('PRAGMA foreign_keys = OFF;');

DB::table('invoices')->truncate();
DB::table('registrations')->truncate();
DB::table('participants')->truncate();

// Delete non-admin users
DB::table('users')->whereNotIn('id', function($query) {
    $query->select('model_id')->from('model_has_roles');
})->delete();

DB::statement('PRAGMA foreign_keys = ON;');

echo "Dummy participants, registrations, invoices, payments, and users cleared.\n";
