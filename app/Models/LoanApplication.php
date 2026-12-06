<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LoanApplication extends Application
{
    protected $table = 'loan_applications';

    protected $fillable = [
        'user_id', 'terms_id', 'amount_kopecks', 'term_months',
        'payment_kopecks', 'total_kopecks',
    ];

    public function terms(): BelongsTo
    {
        return $this->belongsTo(LoanTerm::class, 'terms_id');
    }

    public function events(): HasMany
    {
        return $this->hasMany(LoanStatusEvent::class, 'application_id');
    }
}
