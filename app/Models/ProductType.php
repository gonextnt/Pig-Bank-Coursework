<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;

enum ProductType: string
{
    case Deposit = 'deposit';
    case Loan = 'loan';

    public function label(): string
    {
        return $this === self::Deposit ? 'Вклад' : 'Кредит';
    }

    public function products(): Builder
    {
        return $this === self::Deposit ? Deposit::query() : LoanProduct::query();
    }

    public function applications(): Builder
    {
        return $this === self::Deposit ? DepositApplication::query() : LoanApplication::query();
    }

    public function ownedBy(User $user): HasMany
    {
        return $this === self::Deposit ? $user->depositApplications() : $user->loanApplications();
    }

    public function calculatorUrl(string $segment, mixed $amount = null, mixed $term = null): string
    {
        $parameters = $this === self::Loan ? ['product' => $this->value] : [];
        if (is_scalar($amount) && is_scalar($term)) {
            $parameters += ['amount' => substr((string) $amount, 0, 30), 'term' => substr((string) $term, 0, 15)];
        }

        return route($segment === 'BUSINESS' ? 'business' : 'deposits.show', $parameters)
            .($this === self::Deposit ? '#deposits' : '#credits');
    }

    public function clientRoute(string $action, int $application): string
    {
        $prefix = $this === self::Deposit ? 'applications.' : 'loans.';

        return route($prefix.$action, $application);
    }
}
