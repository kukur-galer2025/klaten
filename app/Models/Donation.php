<?php

namespace App\Models;

use App\Models\Concerns\PresentsStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Donation extends Model
{
    use HasFactory, PresentsStatus;

    public const STATUS_LABELS = [
        'pending' => 'Menunggu Verifikasi',
        'confirmed' => 'Terkonfirmasi',
        'rejected' => 'Ditolak',
    ];

    public const STATUS_TONES = [
        'pending' => 'tone-warning',
        'confirmed' => 'tone-success',
        'rejected' => 'tone-danger',
    ];

    public const TYPES = [
        'donasi' => 'Donasi',
        'sponsor' => 'Sponsor',
        'hibah' => 'Hibah / CSR',
        'infaq' => 'Infaq',
        'zakat' => 'Zakat',
    ];

    /**
     * Funds a donor may support. Matches the ledger categories in FinancialRecord.
     *
     * @var array<string, string>
     */
    public const FUND_CATEGORIES = [
        'sosial' => 'Dana Sosial (rumah singgah & bantuan darurat)',
        'operasional' => 'Dana Operasional',
        'program_talenta' => 'Program Talenta Global',
    ];

    public const PAYMENT_METHODS = [
        'transfer' => 'Transfer Bank',
        'tunai' => 'Tunai',
        'lainnya' => 'Lainnya',
    ];

    protected $fillable = [
        'donation_code', 'user_id', 'donor_name', 'donor_email', 'donor_phone',
        'type', 'amount', 'fund_category', 'payment_method', 'payment_proof',
        'status', 'notes', 'is_anonymous', 'donated_at', 'confirmed_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'donated_at' => 'date',
        'is_anonymous' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (Donation $donation): void {
            if (empty($donation->donation_code)) {
                $donation->donation_code = 'DON-'.date('Ymd').'-'.strtoupper(Str::random(5));
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function confirmedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }

    public function financialRecord(): MorphOne
    {
        return $this->morphOne(FinancialRecord::class, 'reference');
    }

    /**
     * Confirm the donation and book it into the separated fund ledger.
     */
    public function confirm(User $confirmedBy): FinancialRecord
    {
        return DB::transaction(function () use ($confirmedBy): FinancialRecord {
            $this->update(['status' => 'confirmed', 'confirmed_by' => $confirmedBy->id]);

            return FinancialRecord::recordIncomeFrom(
                source: $this,
                fundCategory: $this->fund_category,
                category: $this->typeLabel(),
                description: "{$this->typeLabel()} dari {$this->displayName()} ({$this->donation_code})",
                amount: (float) $this->amount,
                recordedBy: $confirmedBy,
                transactionDate: $this->donated_at,
            );
        });
    }

    public function displayName(): string
    {
        return $this->is_anonymous ? 'Hamba Allah' : $this->donor_name;
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? 'Donasi';
    }

    public function fundCategoryLabel(): string
    {
        return FinancialRecord::FUND_CATEGORIES[$this->fund_category] ?? 'Dana Sosial';
    }

    public function paymentMethodLabel(): string
    {
        return self::PAYMENT_METHODS[$this->payment_method] ?? 'Lainnya';
    }
}
