<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('batch_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        // Seed default templates
        $defaults = [
            'Ultrasonic Testing',
            'Magnetic Particle Testing',
            'Liquid Penetrant Testing',
            'Radiographic Testing',
            'UT Thickness Testing',
            'Paket MT & PT'
        ];

        foreach ($defaults as $name) {
            DB::table('batch_templates')->insert([
                'name' => $name,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('batch_templates');
    }
};
