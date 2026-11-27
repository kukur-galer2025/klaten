<?php

namespace App\Models;

use App\Models\Concerns\PresentsStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bootcamp extends Model
{
    use HasFactory, PresentsStatus, SoftDeletes;

    /**
     * Registration statuses that occupy a seat.
     *
     * @var list<string>
     */
    public const SEAT_STATUSES = ['approved', 'attended', 'completed'];

    public const STATUS_LABELS = [
        'draft' => 'Draft',
        'open' => 'Buka Pendaftaran',
        'full' => 'Kuota Penuh',
        'ongoing' => 'Berlangsung',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    public const STATUS_TONES = [
        'draft' => 'tone-muted',
        'open' => 'tone-success',
        'full' => 'tone-warning',
        'ongoing' => 'tone-info',
        'completed' => 'tone-muted',
        'cancelled' => 'tone-danger',
    ];

    public const CATEGORIES = [
        'bisnis' => 'Bisnis',
        'teknologi' => 'Teknologi',
        'kreatif' => 'Kreatif',
        'pertanian' => 'Pertanian',
        'kuliner' => 'Kuliner',
        'lainnya' => 'Lainnya',
    ];

    public const FORMATS = [
        'offline' => 'Offline',
        'online' => 'Online',
        'hybrid' => 'Hybrid',
    ];

    protected $fillable = [
        'title', 'slug', 'description', 'category', 'mentor_name',
        'mentor_bio', 'mentor_photo', 'start_date', 'end_date',
        'start_time', 'end_time', 'format', 'location', 'meeting_link',
        'max_participants', 'fee', 'is_free', 'thumbnail', 'status',
        'syllabus', 'requirements',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_free' => 'boolean',
        'fee' => 'decimal:2',
    ];

    public function registrations(): HasMany
    {
        return $this->hasMany(BootcampRegistration::class);
    }

    public function approvedRegistrations(): HasMany
    {
        return $this->hasMany(BootcampRegistration::class)->whereIn('status', self::SEAT_STATUSES);
    }

    public function getAvailableSlotsAttribute(): int
    {
        return max(0, $this->max_participants - $this->approvedRegistrations()->count());
    }

    public function isOpenForRegistration(): bool
    {
        return $this->status === 'open' && $this->available_slots > 0 && ! $this->start_date->isPast();
    }

    public function registrationFee(): float
    {
        return $this->is_free ? 0.0 : (float) $this->fee;
    }

    public function formatLabel(): string
    {
        return self::FORMATS[$this->format] ?? 'Offline';
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? 'Lainnya';
    }

    public function scheduleLabel(): string
    {
        $start = $this->start_date->locale('id')->isoFormat('D MMM');
        $end = $this->end_date->locale('id')->isoFormat('D MMM Y');

        return $this->start_date->isSameDay($this->end_date) ? $end : "{$start} – {$end}";
    }

    /**
     * @return list<string>
     */
    public function syllabusItems(): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $this->syllabus))
            ->map(fn (string $line): string => trim($line, " \t-•*"))
            ->filter()
            ->values()
            ->all();
    }
}
