<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        $schedule = [
            ['UT Level II', '2027-01-12'],
            ['PT & MT Level II', '2027-02-02'],
            ['UT Thickness Gauging', '2027-03-30'],
            ['UT Level II', '2027-04-13'],
            ['PT & MT Level II', '2027-05-04'],
            ['UT Thickness Gauging', '2027-06-15'],
            ['UT Level II', '2027-07-06'],
            ['PT & MT Level II', '2027-08-03'],
            ['UT Level II', '2027-10-12'],
            ['PT & MT Level II', '2027-11-09'],
            ['PT & MT Level II', '2027-12-08'],
        ];

        foreach ($schedule as $index => [$method, $start]) {
            DB::table('batches')->where('batch_type', 'certification')->where('method', $method)
                ->whereDate('start_date', $start)->update(['batch_number' => (string) ($index + 1)]);
        }
    }

    public function down(): void
    {
        // Do not overwrite numbers that may have since been edited in the dashboard.
    }
};
