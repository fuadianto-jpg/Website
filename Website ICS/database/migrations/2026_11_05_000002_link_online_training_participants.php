<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('online_training_requests', function (Blueprint $table) {
            $table->foreignId('participant_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('batch_id')->nullable()->constrained()->nullOnDelete();
            $table->string('registration_type')->default('certification');
            $table->date('proposed_date')->nullable();
            $table->string('cv_path')->nullable();
            $table->string('ijazah_path')->nullable();
            $table->string('photo_path')->nullable();
        });
    }
    public function down(): void {
        Schema::table('online_training_requests', function (Blueprint $table) {
            $table->dropConstrainedForeignId('participant_id');
            $table->dropConstrainedForeignId('batch_id');
            $table->dropColumn(['registration_type', 'proposed_date', 'cv_path', 'ijazah_path', 'photo_path']);
        });
    }
};
