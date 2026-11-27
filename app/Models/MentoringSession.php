<?php

namespace App\Models;

use App\Models\Concerns\PresentsStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class MentoringSession extends Model
{
    use HasFactory, PresentsStatus;

    public const STATUS_LABELS = [
        'requested' => 'Diajukan',
        'scheduled' => 'Terjadwal',
        'completed' => 'Selesai',
        'declined' => 'Tidak Dapat Dilayani',
        'cancelled' => 'Dibatalkan',
    ];

    public const STATUS_TONES = [
        'requested' => 'tone-warning',
        'scheduled' => 'tone-info',
        'completed' => 'tone-success',
        'declined' => 'tone-danger',
        'cancelled' => 'tone-muted',
    ];

    public const FORMATS = [
        'online' => 'Online',
        'offline' => 'Tatap muka di Shelter',
    ];

    protected $fillable = [
        'session_code', 'user_id', 'network_profile_id', 'topic', 'description', 'preferred_date',
        'format', 'status', 'scheduled_at', 'location', 'duration_hours', 'notes', 'handled_by',
    ];

    protected $casts = [
        'preferred_date' => 'date',
        'scheduled_at' => 'datetime',
        'duration_hours' => 'decimal:1',
    ];

    protected static function booted(): void
    {
        static::creating(function (MentoringSession $session): void {
            if (empty($session->session_code)) {
                $session->session_code = 'MTR-'.strtoupper(Str::random(7));
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function mentor(): BelongsTo
    {
        return $this->belongsTo(NetworkProfile::class, 'network_profile_id')->withTrashed();
    }

    public function handledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function contribution(): HasOne
    {
        return $this->hasOne(NetworkContribution::class);
    }

    public function formatLabel(): string
    {
        return self::FORMATS[$this->format] ?? 'Online';
    }

    public function isOpen(): bool
    {
        return in_array($this->status, ['requested', 'scheduled'], true);
    }
}
