<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('online_training_requests', function (Blueprint $table) {
            $table->string('applicant_type')->default('individual');
            $table->string('contact_name', 150)->nullable();
            $table->string('contact_phone', 30)->nullable();
            $table->string('contact_email', 254)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('online_training_requests', function (Blueprint $table) {
            $table->dropColumn(['applicant_type', 'contact_name', 'contact_phone', 'contact_email']);
        });
    }
};
