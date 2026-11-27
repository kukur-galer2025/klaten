<?php

namespace App\Models;

use App\Models\Concerns\PresentsStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Model
{
    use HasFactory, PresentsStatus, SoftDeletes;

    public const STATUS_LABELS = [
        'pending' => 'Menunggu Verifikasi',
        'active' => 'Aktif',
        'inactive' => 'Nonaktif',
        'rejected' => 'Ditolak',
    ];

    public const STATUS_TONES = [
        'pending' => 'tone-warning',
        'active' => 'tone-success',
        'inactive' => 'tone-muted',
        'rejected' => 'tone-danger',
    ];

    /**
     * Beneficiary groups from the proposal (slide 5).
     *
     * @var array<string, string>
     */
    public const MEMBER_TYPES = [
        'warga' => 'Warga Klaten di Jakarta',
        'umkm' => 'UMKM & Pelaku Usaha',
        'profesional' => 'Profesional & Komunitas',
        'generasi_muda' => 'Generasi Muda & Talenta',
    ];

    protected $fillable = [
        'user_id', 'nik', 'full_name', 'phone', 'address',
        'origin_city', 'current_city', 'occupation', 'institution',
        'member_type', 'status', 'id_card_photo', 'profile_photo',
        'notes', 'joined_at', 'data_consent_at', 'verified_by',
    ];

    protected $casts = [
        'joined_at' => 'date',
        'data_consent_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'user_id', 'user_id');
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function memberNumber(): string
    {
        return 'KS89-'.str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }

    public function memberTypeLabel(): string
    {
        return self::MEMBER_TYPES[$this->member_type] ?? 'Lainnya';
    }

    public function maskedNik(): string
    {
        return substr($this->nik, 0, 6).str_repeat('•', 6).substr($this->nik, -4);
    }
}
