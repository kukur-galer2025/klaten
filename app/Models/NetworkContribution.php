<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Non-financial contribution (time, knowledge, in-kind support) by a network profile.
 */
class NetworkContribution extends Model
{
    use HasFactory;

    protected $fillable = [
        'network_profile_id', 'mentoring_session_id', 'contributed_on', 'activity',
        'hours', 'beneficiaries', 'notes', 'recorded_by',
    ];

    protected $casts = [
        'contributed_on' => 'date',
        'hours' => 'decimal:1',
    ];

    public function profile(): BelongsTo
    {
        return $this->belongsTo(NetworkProfile::class, 'network_profile_id')->withTrashed();
    }

    public function mentoringSession(): BelongsTo
    {
        return $this->belongsTo(MentoringSession::class);
    }

    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
