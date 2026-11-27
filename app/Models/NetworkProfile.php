<?php

namespace App\Models;

use App\Models\Concerns\PresentsStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * A member of the Klaten Shelter 89 network: mentor, volunteer (relawan) or partner (mitra).
 */
class NetworkProfile extends Model
{
    use HasFactory, PresentsStatus, SoftDeletes;

    /**
     * @var array<string, array{label: string, plural: string, description: string, icon: string, tone: string}>
     */
    public const TYPES = [
        'mentor' => [
            'label' => 'Mentor',
            'plural' => 'Mentor',
            'description' => 'Profesional & praktisi yang berbagi ilmu lewat bootcamp dan sesi mentoring.',
            'icon' => 'bulb',
            'tone' => 'sage',
        ],
        'relawan' => [
            'label' => 'Relawan',
            'plural' => 'Relawan',
            'description' => 'Warga yang menyumbangkan waktu dan tenaga untuk layanan rumah singgah dan kegiatan komunitas.',
            'icon' => 'heart',
            'tone' => 'brick',
        ],
        'mitra' => [
            'label' => 'Mitra',
            'plural' => 'Mitra',
            'description' => 'Perusahaan, lembaga, dan komunitas yang mendukung lewat sponsor, CSR, atau kemitraan usaha.',
            'icon' => 'briefcase',
            'tone' => 'gold',
        ],
    ];

    public const PARTNER_CATEGORIES = [
        'sponsor' => 'Sponsor',
        'csr' => 'CSR Perusahaan',
        'kemitraan_usaha' => 'Kemitraan Usaha',
        'komunitas' => 'Komunitas / Paguyuban',
        'pendidikan' => 'Lembaga Pendidikan',
        'pemerintah' => 'Pemerintah',
        'media' => 'Media',
    ];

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

    protected $fillable = [
        'user_id', 'type', 'name', 'contact_person', 'email', 'phone', 'organization', 'position',
        'expertise', 'partner_category', 'bio', 'contribution_offer', 'availability', 'website',
        'photo', 'is_public', 'share_contact', 'status', 'notes', 'data_consent_at', 'verified_by', 'joined_at',
    ];

    protected $casts = [
        'is_public' => 'boolean',
        'share_contact' => 'boolean',
        'data_consent_at' => 'datetime',
        'joined_at' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function contributions(): HasMany
    {
        return $this->hasMany(NetworkContribution::class);
    }

    public function mentoringSessions(): HasMany
    {
        return $this->hasMany(MentoringSession::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Active profiles whose owner agreed to be shown on the public website.
     */
    public function scopeShowcased(Builder $query): Builder
    {
        return $query->active()->where('is_public', true);
    }

    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type]['label'] ?? ucfirst((string) $this->type);
    }

    public function typeBadge(): string
    {
        return 'badge '.match ($this->type) {
            'mentor' => 'tone-success',
            'relawan' => 'tone-danger',
            'mitra' => 'tone-warning',
            default => 'tone-muted',
        };
    }

    public function partnerCategoryLabel(): ?string
    {
        return self::PARTNER_CATEGORIES[$this->partner_category] ?? null;
    }

    /**
     * @return list<string>
     */
    public function expertiseList(): array
    {
        return collect(explode(',', (string) $this->expertise))
            ->map(fn (string $item): string => trim($item))
            ->filter()
            ->values()
            ->all();
    }

    public function initials(): string
    {
        return collect(preg_split('/\s+/', trim($this->name)))
            ->filter()
            ->take(2)
            ->map(fn (string $word): string => mb_strtoupper(mb_substr($word, 0, 1)))
            ->implode('');
    }

    public function headline(): string
    {
        return collect([$this->position, $this->organization])->filter()->implode(' · ')
            ?: ($this->partnerCategoryLabel() ?? $this->typeLabel());
    }

    public function totalHours(): float
    {
        return (float) $this->contributions()->sum('hours');
    }
}
