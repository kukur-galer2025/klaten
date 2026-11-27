<?php

namespace App\Models;

use App\Models\Concerns\PresentsStatus;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Room extends Model
{
    use HasFactory, PresentsStatus, SoftDeletes;

    public const STATUS_LABELS = [
        'available' => 'Tersedia',
        'occupied' => 'Penuh',
        'maintenance' => 'Perawatan',
    ];

    public const STATUS_TONES = [
        'available' => 'tone-success',
        'occupied' => 'tone-danger',
        'maintenance' => 'tone-warning',
    ];

    public const TYPES = [
        'single' => 'Single',
        'double' => 'Double',
        'shared' => 'Asrama (Shared)',
        'family' => 'Family',
    ];

    protected $fillable = [
        'room_number', 'name', 'type', 'capacity',
        'price_per_night', 'price_per_month', 'status',
        'facilities', 'photo', 'description', 'floor', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'price_per_night' => 'decimal:2',
        'price_per_month' => 'decimal:2',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function activeBookings(): HasMany
    {
        return $this->hasMany(Booking::class)->whereIn('status', Booking::BLOCKING_STATUSES);
    }

    /**
     * Rooms a member may book: active and not under maintenance.
     */
    public function scopeBookable(Builder $query): Builder
    {
        return $query->where('is_active', true)->where('status', '!=', 'maintenance');
    }

    public function isBookable(): bool
    {
        return $this->is_active && $this->status !== 'maintenance';
    }

    /**
     * Number of beds already committed (approved or checked in) for the given stay.
     */
    public function occupiedSlotsBetween(CarbonInterface $checkIn, CarbonInterface $checkOut, ?int $ignoreBookingId = null): int
    {
        return $this->bookings()
            ->whereIn('status', Booking::BLOCKING_STATUSES)
            ->whereDate('check_in', '<', $checkOut->toDateString())
            ->whereDate('check_out', '>', $checkIn->toDateString())
            ->when($ignoreBookingId, fn (Builder $query) => $query->whereKeyNot($ignoreBookingId))
            ->count();
    }

    public function hasAvailabilityBetween(CarbonInterface $checkIn, CarbonInterface $checkOut, ?int $ignoreBookingId = null): bool
    {
        return $this->occupiedSlotsBetween($checkIn, $checkOut, $ignoreBookingId) < $this->capacity;
    }

    /**
     * Sync the operational status with the number of guests currently checked in.
     */
    public function refreshOccupancy(): void
    {
        if ($this->status === 'maintenance') {
            return;
        }

        $checkedIn = $this->bookings()->where('status', 'checked_in')->count();

        $this->update(['status' => $checkedIn >= $this->capacity ? 'occupied' : 'available']);
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? 'Lainnya';
    }

    /**
     * @return list<string>
     */
    public function facilityList(): array
    {
        return collect(explode(',', (string) $this->facilities))
            ->map(fn (string $facility): string => trim($facility))
            ->filter()
            ->values()
            ->all();
    }
}
