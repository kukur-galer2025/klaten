<?php

namespace App\Models;

use App\Models\Concerns\HasManualPayment;
use App\Models\Concerns\PresentsStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Booking extends Model
{
    use HasFactory, HasManualPayment, PresentsStatus, SoftDeletes;

    /**
     * Statuses that hold a bed in the room.
     *
     * @var list<string>
     */
    public const BLOCKING_STATUSES = ['approved', 'checked_in'];

    public const STATUS_LABELS = [
        'pending' => 'Menunggu',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
        'checked_in' => 'Check-in',
        'checked_out' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    public const STATUS_TONES = [
        'pending' => 'tone-warning',
        'approved' => 'tone-info',
        'rejected' => 'tone-danger',
        'checked_in' => 'tone-success',
        'checked_out' => 'tone-muted',
        'cancelled' => 'tone-muted',
    ];

    /**
     * Purposes of stay from the proposal (slide 4).
     *
     * @var array<string, string>
     */
    public const PURPOSES = [
        'kerja' => 'Kerja',
        'kesehatan' => 'Kesehatan',
        'pendidikan' => 'Pendidikan',
        'sosial' => 'Kegiatan Sosial',
        'lainnya' => 'Lainnya',
    ];

    protected $fillable = [
        'booking_code', 'user_id', 'room_id', 'check_in', 'check_out',
        'duration_days', 'duration_type', 'total_price', 'status',
        'purpose', 'notes', 'rejection_reason', 'approved_by', 'approved_at',
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
        'approved_at' => 'datetime',
        'paid_at' => 'datetime',
        'total_price' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function (Booking $booking): void {
            if (empty($booking->booking_code)) {
                $booking->booking_code = 'BKG-'.strtoupper(Str::random(8));
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class)->withTrashed();
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function purposeLabel(): string
    {
        return self::PURPOSES[$this->purpose] ?? 'Lainnya';
    }

    public function durationLabel(): string
    {
        if ($this->duration_type === 'month') {
            return max(1, (int) ceil($this->duration_days / 30)).' bulan';
        }

        return $this->duration_days.' malam';
    }

    public function isCancellable(): bool
    {
        return in_array($this->status, ['pending', 'approved'], true);
    }

    public function payableAmount(): float
    {
        return (float) $this->total_price;
    }

    public function financeFundCategory(): string
    {
        return 'sosial';
    }

    public function financeCategory(): string
    {
        return 'Rumah Singgah';
    }

    public function financeDescription(): string
    {
        return "Pembayaran booking {$this->booking_code}";
    }
}
