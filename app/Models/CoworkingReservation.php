<?php

namespace App\Models;

use App\Models\Concerns\HasManualPayment;
use App\Models\Concerns\PresentsStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class CoworkingReservation extends Model
{
    use HasFactory, HasManualPayment, PresentsStatus, SoftDeletes;

    public const STATUS_LABELS = [
        'pending' => 'Menunggu',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    public const STATUS_TONES = [
        'pending' => 'tone-warning',
        'approved' => 'tone-success',
        'rejected' => 'tone-danger',
        'completed' => 'tone-info',
        'cancelled' => 'tone-muted',
    ];

    protected $fillable = [
        'reservation_code', 'user_id', 'space_type', 'reservation_date',
        'start_time', 'end_time', 'duration_hours', 'capacity_needed',
        'total_price', 'status', 'purpose', 'notes',
    ];

    protected $casts = [
        'reservation_date' => 'date',
        'paid_at' => 'datetime',
        'total_price' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function (CoworkingReservation $reservation): void {
            if (empty($reservation->reservation_code)) {
                $reservation->reservation_code = 'CW-'.strtoupper(Str::random(8));
            }
        });
    }

    /**
     * @return array<string, array{label: string, price_per_hour: int, per_person: bool, units: int, max_people: int, description: string}>
     */
    public static function spaces(): array
    {
        return config('shelter.coworking.spaces');
    }

    public static function calculatePrice(string $spaceType, int $hours, int $people): float
    {
        $space = self::spaces()[$spaceType];
        $multiplier = $space['per_person'] ? $people : 1;

        return (float) $space['price_per_hour'] * $hours * $multiplier;
    }

    /**
     * Check seats (desks) or rooms left for an approved time slot.
     */
    public static function hasAvailability(string $spaceType, string $date, string $startTime, string $endTime, int $people, ?int $ignoreId = null): bool
    {
        $space = self::spaces()[$spaceType];

        $overlapping = self::query()
            ->where('space_type', $spaceType)
            ->where('status', 'approved')
            ->whereDate('reservation_date', $date)
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime)
            ->when($ignoreId, fn (Builder $query) => $query->whereKeyNot($ignoreId));

        $used = $space['per_person'] ? (int) $overlapping->sum('capacity_needed') : $overlapping->count();
        $requested = $space['per_person'] ? $people : 1;

        return $used + $requested <= $space['units'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function spaceTypeLabel(): string
    {
        return self::spaces()[$this->space_type]['label'] ?? 'Hot Desk';
    }

    public function timeRange(): string
    {
        return substr((string) $this->start_time, 0, 5).' – '.substr((string) $this->end_time, 0, 5);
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
        return 'produktif';
    }

    public function financeCategory(): string
    {
        return 'Coworking & Ruang Rapat';
    }

    public function financeDescription(): string
    {
        return "Reservasi {$this->spaceTypeLabel()} {$this->reservation_code}";
    }
}
