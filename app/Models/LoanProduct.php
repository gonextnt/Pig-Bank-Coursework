<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class LoanProduct extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['code', 'name', 'segment'];

    public function terms(): HasMany
    {
        return $this->hasMany(LoanTerm::class);
    }

    public function currentTerms(): HasOne
    {
        return $this->terms()->one()->ofMany('version', 'max');
    }
}
