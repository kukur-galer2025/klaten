<?php

namespace App\Models;

use App\Models\Concerns\PresentsStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Complaint extends Model
{
    use HasFactory, PresentsStatus;

    public const STATUS_LABELS = [
        'open' => 'Baru',
        'in_progress' => 'Diproses',
        'resolved' => 'Selesai',
        'closed' => 'Ditutup',
    ];

    public const STATUS_TONES = [
        'open' => 'tone-danger',
        'in_progress' => 'tone-warning',
        'resolved' => 'tone-success',
        'closed' => 'tone-muted',
    ];

    public const CATEGORIES = [
        'fasilitas' => 'Fasilitas',
        'pelayanan' => 'Pelayanan',
        'keamanan' => 'Keamanan',
        'keuangan' => 'Keuangan',
        'lainnya' => 'Lainnya',
    ];

    public const PRIORITIES = [
        'low' => 'Rendah',
        'medium' => 'Sedang',
        'high' => 'Tinggi',
        'urgent' => 'Darurat',
    ];

    public const PRIORITY_TONES = [
        'low' => 'tone-muted',
        'medium' => 'tone-info',
        'high' => 'tone-warning',
        'urgent' => 'tone-danger',
    ];

    protected $fillable = [
        'complaint_code', 'user_id', 'reporter_name', 'reporter_email', 'reporter_phone',
        'category', 'subject', 'description', 'attachment', 'priority', 'status',
        'response', 'handled_by', 'resolved_at',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Complaint $complaint): void {
            if (empty($complaint->complaint_code)) {
                $complaint->complaint_code = 'CMP-'.date('Ymd').'-'.strtoupper(Str::random(5));
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function handledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? 'Lainnya';
    }

    public function priorityLabel(): string
    {
        return self::PRIORITIES[$this->priority] ?? 'Sedang';
    }

    public function priorityBadge(): string
    {
        return 'badge '.(self::PRIORITY_TONES[$this->priority] ?? 'tone-muted');
    }
}
