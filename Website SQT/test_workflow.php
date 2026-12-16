<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

function checkCounts($label) {
    echo "[$label] Users: " . \App\Models\User::count() . 
         ", Batches: " . \App\Models\Batch::count() . "\n";
}

checkCounts("Initial State");

// 1. Create dummy batch
\DB::unprepared("INSERT INTO batches (method, level, quota, price, location, start_date, end_date, status, batch_type, lecture) VALUES ('Test Method', '1', 10, 1000, 'Test Location', '2026-06-05', '2026-06-15', 'Upcoming', 'Initial', 'Test Lecture');");
checkCounts("After Insert");

// 2. Simulate Backup
$controller = app(\App\Http\Controllers\Admin\SettingController::class);
$reflection = new ReflectionClass($controller);
$methodGenerate = $reflection->getMethod('generateSqlDump');
$methodGenerate->setAccessible(true);
$sqlContent = $methodGenerate->invoke($controller);

$zipPath = storage_path('app/test_backup.zip');
$zip = new \ZipArchive();
if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === true) {
    $zip->addFromString('database.sql', $sqlContent);
    $zip->close();
    echo "[Backup] Created test_backup.zip\n";
}

// 3. Clear data
\DB::statement("PRAGMA foreign_keys=OFF;");
\DB::table('batches')->truncate();
\DB::statement("PRAGMA foreign_keys=ON;");
checkCounts("After Truncate");

// 4. Simulate Restore
$file = new \Illuminate\Http\UploadedFile(
    $zipPath,
    'test_backup.zip',
    'application/zip',
    null,
    true
);
$request = \Illuminate\Http\Request::create('/admin/settings/restore', 'POST');
$request->files->set('backup_file', $file);

try {
    $response = $controller->restoreBackup($request);
    if (session()->has('error')) {
        echo "[Restore] Error: " . session('error') . "\n";
    }
    if (session()->has('success')) {
        echo "[Restore] Success: " . session('success') . "\n";
    }
} catch (\Exception $e) {
    echo "[Restore] Exception: " . $e->getMessage() . "\n";
}

checkCounts("After Restore");

@unlink($zipPath);
