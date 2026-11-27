<?php

namespace App\Models;

use App\Models\Concerns\HasManualPayment;
use App\Models\Concerns\PresentsStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class BootcampRegistration extends Model
{
    use HasFactory, HasManualPayment, PresentsStatus;

    public const STATUS_LABELS = [
        'pending' => 'Menunggu',
        'approved' => 'Diterima',
        'rejected' => 'Ditolak',
        'attended' => 'Hadir',
        'completed' => 'Lulus',
        'cancelled' => 'Dibatalkan',
    ];

    public const STATUS_TONES = [
        'pending' => 'tone-warning',
        'approved' => 'tone-success',
        'rejected' => 'tone-danger',
        'attended' => 'tone-info',
        'completed' => 'tone-accent',
        'cancelled' => 'tone-muted',
    ];

    /**
     * `fee_paid` holds the registration fee snapshot taken when the member registered.
     */
    protected $fillable = [
        'bootcamp_id', 'user_id', 'registration_code', 'status',
        'motivation', 'fee_paid', 'payment_proof', 'score', 'certificate', 'notes',
    ];

    protected $casts = [
        'fee_paid' => 'decimal:2',
        'score' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (BootcampRegistration $registration): void {
            if (empty($registration->registration_code)) {
                $registration->registration_code = 'REG-'.strtoupper(Str::random(8));
            }
        });
    }

    public function bootcamp(): BelongsTo
    {
        return $this->belongsTo(Bootcamp::class)->withTrashed();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isCancellable(): bool
    {
        return in_array($this->status, ['pending', 'approved'], true)
            && ! $this->bootcamp->start_date->isPast();
    }

    public function payableAmount(): float
    {
        return (float) $this->fee_paid;
    }

    public function financeFundCategory(): string
    {
        return 'produktif';
    }

    public function financeCategory(): string
    {
        return 'Business Bootcamp';
    }

    public function financeDescription(): string
    {
        return "Biaya bootcamp {$this->bootcamp->title} ({$this->registration_code})";
    }
}
