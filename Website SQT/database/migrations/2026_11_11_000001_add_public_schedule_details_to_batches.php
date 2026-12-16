<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('batches', function (Blueprint $table) {
            $table->string('batch_number', 50)->nullable();
            $table->unsignedSmallInteger('training_days')->nullable();
        });
        $entries = [
            ['UT Level II', '2027-01-12', '2027-01-27', 14, 8000000, 1, ['UT']],
            ['PT & MT Level II', '2027-02-02', '2027-02-10', 8, 7000000, 1, ['PT', 'MT']],
            ['UT Thickness Gauging', '2027-03-30', '2027-04-01', 3, 4000000, 1, ['UT']],
            ['UT Level II', '2027-04-13', '2027-04-28', 14, 8000000, 2, ['UT']],
            ['PT & MT Level II', '2027-05-04', '2027-05-12', 8, 7000000, 2, ['PT', 'MT']],
            ['UT Thickness Gauging', '2027-06-15', '2027-06-17', 3, 4000000, 2, ['UT']],
            ['UT Level II', '2027-07-06', '2027-07-21', 14, 8000000, 3, ['UT']],
            ['PT & MT Level II', '2027-08-03', '2027-08-11', 8, 7000000, 3, ['PT', 'MT']],
            ['UT Level II', '2027-10-12', '2027-10-27', 14, 8000000, 4, ['UT']],
            ['PT & MT Level II', '2027-11-09', '2027-11-17', 8, 7000000, 4, ['PT', 'MT']],
            ['PT & MT Level II', '2027-12-08', '2027-12-15', 8, 7000000, 5, ['PT', 'MT']],
        ];
        foreach ($entries as [$method, $start, $end, $days, $price, $number, $methods]) {
            if (DB::table('batches')->where('batch_type', 'certification')->where('method', $method)->where('start_date', $start)->exists()) continue;
            DB::table('batches')->insert(['batch_type' => 'certification', 'method' => $method, 'level' => 'Level II', 'start_date' => $start, 'end_date' => $end, 'location' => 'Balikpapan', 'price' => $price, 'quota' => 18, 'status' => $number === 1 ? 'active' : 'inactive', 'batch_number' => (string) $number, 'training_days' => $days, 'bundle_methods' => json_encode($methods), 'created_at' => now(), 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        Schema::table('batches', function (Blueprint $table) {
            $table->dropColumn(['batch_number', 'training_days']);
        });
    }
};
