<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

abstract class Application extends Model
{
    public const UPDATED_AT = null;

    public const STATUSES = ['NEW', 'IN_WORK', 'APPROVED', 'REJECTED', 'CANCELLED'];

    abstract public function terms(): BelongsTo;

    abstract public function events(): HasMany;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function latestEvent(): HasOne
    {
        return $this->events()->one()->latestOfMany();
    }

    public function details(): array
    {
        return $this->attributesToArray() + [
            'rate_bps' => $this->terms->rate_bps,
            'status' => $this->latestEvent?->status,
        ];
    }
}
