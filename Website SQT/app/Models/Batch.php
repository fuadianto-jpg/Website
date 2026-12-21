<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\DB;

class Batch extends Model
{
    protected $fillable = [
        'batch_type',
        'method',
        'bundle_methods',
        'level',
        'start_date',
        'end_date',
        'registration_deadline',
        'location',
        'price',
        'quota',
        'status',
        'training_dates',
        'lecture',
        'batch_number',
        'training_days',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'registration_deadline' => 'date',
        'price' => 'decimal:2',
        'bundle_methods' => 'array',
        'training_dates' => 'array',
    ];

    /**
     * Check if this batch is a bundle (contains multiple methods).
     */
    public function isBundled(): bool
    {
        return !empty($this->bundle_methods) && count($this->bundle_methods) > 1;
    }

    /**
     * Get the individual methods for this batch.
     * For a bundle, returns the array of methods.
     * For a regular batch, returns a single-element array.
     */
    public function getIndividualMethods(): array
    {
        if (!empty($this->bundle_methods)) {
            return $this->bundle_methods;
        }

        return [$this->method];
    }

    /**
     * Get specific training start and end dates for a method.
     * Fallbacks to batch start and end dates if specific dates are not set.
     */
    public function getTrainingDatesForMethod($methodName): array
    {
        if (!empty($this->training_dates) && isset($this->training_dates[$methodName])) {
            $dates = $this->training_dates[$methodName];
            if (!empty($dates['start']) && !empty($dates['end'])) {
                return [
                    'start' => $dates['start'],
                    'end' => $dates['end'],
                ];
            }
        }

        return [
            'start' => $this->start_date ? $this->start_date->format('Y-m-d') : null,
            'end' => $this->end_date ? $this->end_date->format('Y-m-d') : null,
        ];
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(Participant::class, 'registrations');
    }

    /**
     * Get the count of unique participants registered in this batch.
     */
    public function uniqueParticipantsCount(): int
    {
        return $this->registrations()->distinct()->count('participant_id');
    }

    /**
     * Get the count of unique participants with active registrations (paid or pending verification/payment).
     */
    public function activeParticipantsCount(): int
    {
        return $this->registrations()
            ->whereIn('status', ['lunas', 'menunggu_verifikasi', 'menunggu_pembayaran', 'menunggu_verifikasi_pembayaran'])
            ->distinct()
            ->count('participant_id');
    }

    /** Count participants with an active registration or an online request once per batch. */
    public function requestedSeatsCount(): int
    {
        $registered = DB::table('registrations')
            ->where('batch_id', $this->id)
            ->whereIn('status', ['lunas', 'menunggu_verifikasi', 'menunggu_pembayaran', 'menunggu_verifikasi_pembayaran'])
            ->whereNotNull('participant_id')
            ->select('participant_id');

        $requested = DB::table('online_training_requests')
            ->where('batch_id', $this->id)
            ->whereNotNull('participant_id')
            ->select('participant_id');

        return DB::query()->fromSub($registered->union($requested), 'batch_seats')->count();
    }

    /**
     * Synchronize certification batch statuses:
     * - Batches on or past their start date become 'completed'.
     * - The earliest upcoming batch per method is 'active' (Open Registration).
     * - Within 14 days of the earliest upcoming batch's start date, the next batch for that method also becomes 'active'.
     */
    public static function syncScheduleStatuses(?CarbonInterface $referenceDate = null): void
    {
        $today = ($referenceDate ? $referenceDate->copy() : today('Asia/Makassar'))->startOfDay();
        $todayDate = $today->toDateString();
        $openLeadDate = $today->copy()->addDays(14)->toDateString();

        $batches = static::where('batch_type', 'certification')
            ->whereIn('status', ['active', 'inactive', 'completed'])
            ->orderBy('start_date')
            ->orderBy('id')
            ->get();

        $batches->groupBy('method')->each(function ($methodBatches) use ($todayDate, $openLeadDate) {
            $upcoming = $methodBatches->filter(
                fn (self $batch) => $batch->start_date && $batch->start_date->toDateString() > $todayDate && $batch->status !== 'completed'
            )->values();

            $firstUpcoming = $upcoming->get(0);
            $secondUpcoming = $upcoming->get(1);
            $openSecond = $firstUpcoming && $secondUpcoming
                && $firstUpcoming->start_date->toDateString() <= $openLeadDate;

            foreach ($methodBatches as $batch) {
                if (!$batch->start_date) {
                    continue;
                }

                if ($batch->start_date->toDateString() <= $todayDate) {
                    $targetStatus = 'completed';
                } elseif ($firstUpcoming && $batch->id === $firstUpcoming->id) {
                    $targetStatus = 'active';
                } elseif ($openSecond && $batch->id === $secondUpcoming->id) {
                    $targetStatus = 'active';
                } else {
                    $targetStatus = $batch->status === 'completed' ? 'completed' : 'inactive';
                }

                if ($batch->status !== $targetStatus) {
                    $batch->update(['status' => $targetStatus]);
                }
            }
        });
    }
}
