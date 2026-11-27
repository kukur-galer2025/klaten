<?php

namespace App\Models\Concerns;

/**
 * Presents a model's `status` column using the STATUS_LABELS and STATUS_TONES
 * constants declared on the model.
 */
trait PresentsStatus
{
    public function statusLabel(): string
    {
        return static::STATUS_LABELS[$this->status] ?? ucfirst((string) $this->status);
    }

    public function statusBadge(): string
    {
        return 'badge '.(static::STATUS_TONES[$this->status] ?? 'tone-muted');
    }
}
