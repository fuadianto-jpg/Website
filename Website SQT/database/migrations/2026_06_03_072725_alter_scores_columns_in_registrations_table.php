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
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropColumn(['theory_score', 'practical_score']);
            $table->decimal('score_general', 5, 2)->nullable()->after('passing_status');
            $table->decimal('score_specific', 5, 2)->nullable()->after('score_general');
            $table->decimal('score_practical', 5, 2)->nullable()->after('score_specific');
            $table->timestamp('scores_updated_at')->nullable()->after('score_practical');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropColumn(['score_general', 'score_specific', 'score_practical', 'scores_updated_at']);
            $table->decimal('theory_score', 5, 2)->nullable()->after('passing_status');
            $table->decimal('practical_score', 5, 2)->nullable()->after('theory_score');
        });
    }
};
