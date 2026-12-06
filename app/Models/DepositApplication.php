<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DepositApplication extends Application
{
    protected $table = 'applications';

    protected $fillable = [
        'user_id', 'terms_id', 'amount_kopecks', 'term_months',
        'income_kopecks', 'total_kopecks',
    ];

    public function terms(): BelongsTo
    {
        return $this->belongsTo(DepositTerm::class, 'terms_id');
    }

    public function events(): HasMany
    {
        return $this->hasMany(ApplicationStatusEvent::class, 'application_id');
    }
}
