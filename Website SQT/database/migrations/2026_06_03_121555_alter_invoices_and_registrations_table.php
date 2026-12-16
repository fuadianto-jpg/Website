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
            $table->foreignId('invoice_id')->nullable()->constrained('invoices')->nullOnDelete();
        });

        Schema::table('invoices', function (Blueprint $table) {
            $table->foreignId('participant_id')->nullable()->constrained('participants')->cascadeOnDelete();
        });

        // Migrate existing data
        $invoices = \Illuminate\Support\Facades\DB::table('invoices')->get();
        foreach ($invoices as $inv) {
            if (isset($inv->registration_id) && $inv->registration_id) {
                \Illuminate\Support\Facades\DB::table('registrations')
                    ->where('id', $inv->registration_id)
                    ->update(['invoice_id' => $inv->id]);
                    
                $reg = \Illuminate\Support\Facades\DB::table('registrations')
                    ->where('id', $inv->registration_id)
                    ->first();
                    
                if ($reg) {
                    \Illuminate\Support\Facades\DB::table('invoices')
                        ->where('id', $inv->id)
                        ->update(['participant_id' => $reg->participant_id]);
                }
            }
        }
        
        // Note: For SQLite, we avoid dropping the old registration_id column
        // to prevent schema lock issues. We'll just leave it and make it nullable if possible,
        // but since we can't easily alter it to nullable in SQLite without doctrine, 
        // we'll leave it as is and insert a dummy/first registration_id when creating new ones.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropForeign(['participant_id']);
            $table->dropColumn('participant_id');
        });

        Schema::table('registrations', function (Blueprint $table) {
            $table->dropForeign(['invoice_id']);
            $table->dropColumn('invoice_id');
        });
    }
};
