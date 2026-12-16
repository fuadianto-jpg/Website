<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('participant_id')->constrained()->onDelete('cascade');
            $table->foreignId('batch_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('registration_type')->default('certification'); // certification, recertification
            $table->date('proposed_date')->nullable();
            $table->string('method')->nullable();
            $table->string('level')->nullable();
            $table->string('registration_number')->unique()->nullable();
            $table->string('payment_type')->default('pribadi'); // pribadi, perusahaan
            $table->string('status')->default('menunggu_verifikasi'); // menunggu_verifikasi, menunggu_pembayaran, lunas, rejected
            $table->string('passing_status')->default('pending'); // pending, lulus, tidak_lulus
            $table->integer('score')->nullable();
            $table->string('certificate_number')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
