<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

\DB::unprepared("INSERT INTO batches (method, level, price, location, start_date, end_date, status, batch_type, lecture) VALUES ('Test Method', '1', 1000, 'Test Location', '2026-06-05', '2026-06-15', 'Upcoming', 'Initial', 'Test Lecture');");

echo "Initial Batch Count: " . \App\Models\Batch::count() . "\n";

// 2. Generate dump
$controller = app(\App\Http\Controllers\Admin\SettingController::class);
$reflection = new ReflectionClass($controller);
$method = $reflection->getMethod('generateSqlDump');
$method->setAccessible(true);
$sqlContent = $method->invoke($controller);

// 3. Clear data
\DB::statement("PRAGMA foreign_keys=OFF;");
\DB::table('batches')->truncate();
\DB::statement("PRAGMA foreign_keys=ON;");
echo "Count after clear: " . \App\Models\Batch::count() . "\n";

// 4. Restore
\DB::statement("PRAGMA foreign_keys=OFF;");
$result = \DB::unprepared($sqlContent);
\DB::statement("PRAGMA foreign_keys=ON;");

echo "Count after restore: " . \App\Models\Batch::count() . "\n";
var_dump($result);
