<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    public const ROLE_CLIENT = 'CLIENT';

    public const ROLE_EMPLOYEE = 'EMPLOYEE';

    public const UPDATED_AT = null;

    protected $fillable = ['phone', 'full_name', 'role', 'code_hash'];

    protected $hidden = ['code_hash'];

    protected $authPasswordName = 'code_hash';

    protected $rememberTokenName = '';

    public function depositApplications(): HasMany
    {
        return $this->hasMany(DepositApplication::class);
    }

    public function loanApplications(): HasMany
    {
        return $this->hasMany(LoanApplication::class);
    }
}
