<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;

class Registration extends Model
{
    protected $fillable = [
        'participant_id',
        'batch_id',
        'invoice_id',
        'registration_type',
        'proposed_date',
        'method',
        'level',
        'registration_number',
        'payment_type',
        'status',
        'passing_status',
        'score_general',
        'score_specific',
        'score_practical',
        'scores_updated_at',
        'certificate_number',
        'attendance_completed',
        'shade_of_grey_score',
        'color_blindness_score',
        'near_vision_score',
        'near_vision_corrected',
    ];

    protected $casts = [
        'scores_updated_at' => 'datetime',
        'proposed_date' => 'date',
        'attendance_completed' => 'boolean',
        'near_vision_corrected' => 'boolean',
    ];

    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function isCompanyRegistration(): bool
    {
        return DB::table('online_training_requests')->where('participant_id', $this->participant_id)
            ->where('registration_type', $this->registration_type)
            ->where(function ($query) {
                $query->where('batch_id', $this->batch_id);
                if ($this->registration_type === 'recertification') {
                    $query->orWhereNull('batch_id');
                }
            })->where('applicant_type', 'company')->exists();
    }
}
