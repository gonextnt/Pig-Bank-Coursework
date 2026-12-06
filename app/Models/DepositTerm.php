<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DepositTerm extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'version', 'rate_bps', 'min_amount_kopecks', 'max_amount_kopecks',
        'min_term_months', 'max_term_months', 'published_by',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Deposit::class, 'deposit_id');
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'published_by');
    }
}
