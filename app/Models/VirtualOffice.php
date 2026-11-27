<?php

namespace App\Models;

use App\Models\Concerns\HasManualPayment;
use App\Models\Concerns\PresentsStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class VirtualOffice extends Model
{
    use HasFactory, HasManualPayment, PresentsStatus, SoftDeletes;

    public const STATUS_LABELS = [
        'pending' => 'Menunggu',
        'active' => 'Aktif',
        'suspended' => 'Ditangguhkan',
        'expired' => 'Berakhir',
        'rejected' => 'Ditolak',
    ];

    public const STATUS_TONES = [
        'pending' => 'tone-warning',
        'active' => 'tone-success',
        'suspended' => 'tone-danger',
        'expired' => 'tone-muted',
        'rejected' => 'tone-danger',
    ];

    protected $fillable = [
        'registration_code', 'user_id', 'business_name', 'business_type',
        'business_description', 'nib', 'npwp', 'plan', 'monthly_fee',
        'duration_months', 'total_price',
        'status', 'start_date', 'end_date', 'services_included',
        'business_logo', 'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'paid_at' => 'datetime',
        'monthly_fee' => 'decimal:2',
        'total_price' => 'decimal:2',
        'services_included' => 'array',
    ];

    protected static function booted(): void
    {
        static::creating(function (VirtualOffice $virtualOffice): void {
            if (empty($virtualOffice->registration_code)) {
                $virtualOffice->registration_code = 'VO-'.strtoupper(Str::random(8));
            }
        });
    }

    /**
     * @return array<string, array{label: string, monthly_fee: int, tagline: string, services: list<string>}>
     */
    public static function plans(): array
    {
        return config('shelter.virtual_office.plans');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function planLabel(): string
    {
        return self::plans()[$this->plan]['label'] ?? ucfirst((string) $this->plan);
    }

    /**
     * Treat an active membership past its end date as expired, without a scheduler.
     */
    public function effectiveStatus(): string
    {
        if ($this->status === 'active' && $this->end_date?->isPast()) {
            return 'expired';
        }

        return $this->status;
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->effectiveStatus()] ?? ucfirst((string) $this->status);
    }

    public function statusBadge(): string
    {
        return 'badge '.(self::STATUS_TONES[$this->effectiveStatus()] ?? 'tone-muted');
    }

    public function payableAmount(): float
    {
        return (float) $this->total_price;
    }

    public function financeFundCategory(): string
    {
        return 'produktif';
    }

    public function financeCategory(): string
    {
        return 'Virtual Office';
    }

    public function financeDescription(): string
    {
        return "Virtual Office {$this->planLabel()} {$this->duration_months} bulan – {$this->business_name} ({$this->registration_code})";
    }
}
