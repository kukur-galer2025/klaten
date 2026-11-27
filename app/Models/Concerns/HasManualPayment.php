<?php

namespace App\Models\Concerns;

use App\Models\FinancialRecord;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Manual (transfer + proof) payment flow without a payment gateway.
 *
 * Confirming a payment writes an income entry to the financial ledger under
 * the fund category of the service, keeping social and productive funds apart.
 */
trait HasManualPayment
{
    public const PAYMENT_LABELS = [
        'unpaid' => 'Belum Bayar',
        'paid' => 'Lunas',
        'waived' => 'Dibebaskan',
        'free' => 'Gratis',
    ];

    public const PAYMENT_TONES = [
        'unpaid' => 'tone-warning',
        'paid' => 'tone-success',
        'waived' => 'tone-info',
        'free' => 'tone-info',
    ];

    abstract public function payableAmount(): float;

    abstract public function financeFundCategory(): string;

    abstract public function financeCategory(): string;

    abstract public function financeDescription(): string;

    public static function bootHasManualPayment(): void
    {
        static::creating(function (self $model): void {
            if ($model->payableAmount() <= 0) {
                $model->payment_status = 'free';
            }
        });
    }

    public function paymentStatusLabel(): string
    {
        return self::PAYMENT_LABELS[$this->payment_status] ?? 'Belum Bayar';
    }

    public function paymentBadge(): string
    {
        return 'badge '.(self::PAYMENT_TONES[$this->payment_status] ?? 'tone-warning');
    }

    public function isPaymentSettled(): bool
    {
        return in_array($this->payment_status, ['paid', 'waived', 'free'], true);
    }

    public function awaitsPayment(): bool
    {
        return $this->payment_status === 'unpaid' && $this->payableAmount() > 0;
    }

    public function attachPaymentProof(UploadedFile $file): void
    {
        if ($this->payment_proof) {
            Storage::disk('local')->delete($this->payment_proof);
        }

        $this->forceFill(['payment_proof' => $file->store('payments', 'local')])->save();
    }

    public function confirmPayment(User $confirmedBy): ?FinancialRecord
    {
        return DB::transaction(function () use ($confirmedBy): ?FinancialRecord {
            $this->forceFill(['payment_status' => 'paid', 'paid_at' => now()])->save();

            if ($this->payableAmount() <= 0) {
                return null;
            }

            return FinancialRecord::recordIncomeFrom(
                source: $this,
                fundCategory: $this->financeFundCategory(),
                category: $this->financeCategory(),
                description: $this->financeDescription(),
                amount: $this->payableAmount(),
                recordedBy: $confirmedBy,
            );
        });
    }

    public function waivePayment(): void
    {
        $this->forceFill(['payment_status' => 'waived', 'paid_at' => null])->save();
    }
}
