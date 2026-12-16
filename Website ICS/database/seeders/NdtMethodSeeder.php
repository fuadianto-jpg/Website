<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NdtMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $methods = [
            ['name' => 'Ultrasonic', 'code' => 'UT'],
            ['name' => 'Magnetic Particle', 'code' => 'MT'],
            ['name' => 'Liquid Penetrant', 'code' => 'PT'],
            ['name' => 'Radiography', 'code' => 'RT'],
            ['name' => 'UT Thickness', 'code' => 'UTG'],
        ];

        foreach ($methods as $method) {
            \App\Models\NdtMethod::firstOrCreate(
                ['name' => $method['name']],
                ['code' => $method['code']]
            );
        }
    }
}
