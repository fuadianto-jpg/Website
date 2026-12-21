<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('batches', 'registration_deadline')) {
            Schema::table('batches', function (Blueprint $table) {
                $table->date('registration_deadline')->nullable()->after('end_date');
            });
        }

        // Remove unreferenced 2027 certification batches so the updated 2027 schedule replaces the old draft.
        DB::table('batches')
            ->where('batch_type', 'certification')
            ->whereYear('start_date', 2027)
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('registrations')
                    ->whereColumn('registrations.batch_id', 'batches.id');
            })
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('online_training_requests')
                    ->whereColumn('online_training_requests.batch_id', 'batches.id');
            })
            ->delete();

        $entries = [
            ['UT Level II', '2027-01-12', '2027-01-26', 13, '2027-01-05', 8500000, 1, ['UT']],
            ['UT Thickness Gauging', '2027-02-02', '2027-02-04', 3, '2027-01-26', 4500000, 2, ['UT']],
            ['PT & MT Level II', '2027-03-30', '2027-04-07', 8, '2027-03-23', 7500000, 3, ['PT', 'MT']],
            ['UT Thickness Gauging', '2027-05-11', '2027-05-13', 3, '2027-05-04', 4500000, 4, ['UT']],
            ['UT Level II', '2027-06-08', '2027-06-22', 13, '2027-06-01', 8500000, 5, ['UT']],
            ['PT & MT Level II', '2027-07-20', '2027-07-28', 8, '2027-07-13', 7500000, 6, ['PT', 'MT']],
            ['UT Thickness Gauging', '2027-08-10', '2027-08-12', 3, '2027-08-03', 4500000, 7, ['UT']],
            ['UT Level II', '2027-09-07', '2027-09-21', 13, '2027-08-31', 8500000, 8, ['UT']],
            ['PT & MT Level II', '2027-10-12', '2027-10-20', 8, '2027-10-05', 7500000, 9, ['PT', 'MT']],
            ['UT Level II', '2027-11-09', '2027-11-23', 13, '2027-11-02', 8500000, 10, ['UT']],
            ['PT & MT Level II', '2027-12-07', '2027-12-15', 8, '2027-11-30', 7500000, 11, ['PT', 'MT']],
        ];

        foreach ($entries as [$method, $start, $end, $days, $deadline, $price, $number, $methods]) {
            $existing = DB::table('batches')
                ->where('batch_type', 'certification')
                ->where('method', $method)
                ->whereDate('start_date', $start)
                ->first();

            if ($existing) {
                DB::table('batches')->where('id', $existing->id)->update([
                    'end_date' => $end,
                    'training_days' => $days,
                    'registration_deadline' => $deadline,
                    'price' => $price,
                    'batch_number' => (string) $number,
                    'bundle_methods' => json_encode($methods),
                    'updated_at' => now(),
                ]);
                continue;
            }

            DB::table('batches')->insert([
                'batch_type' => 'certification',
                'method' => $method,
                'level' => 'Level II',
                'start_date' => $start,
                'end_date' => $end,
                'registration_deadline' => $deadline,
                'location' => 'Balikpapan',
                'price' => $price,
                'quota' => 18,
                'status' => $number <= 3 ? 'active' : 'inactive',
                'batch_number' => (string) $number,
                'training_days' => $days,
                'bundle_methods' => json_encode($methods),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('batches', 'registration_deadline')) {
            Schema::table('batches', function (Blueprint $table) {
                $table->dropColumn('registration_deadline');
            });
        }
    }
};
