<?php

namespace App\Models\Concerns;

use App\Models\Company;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Reusable tenant isolation trait for Phase 2-5 financial models
 * (ledgers, bank_accounts, bank_transactions, vouchers, invoices, etc.).
 */
trait BelongsToCompany
{
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function scopeForCompany(Builder $query, int|Company $company): Builder
    {
        $companyId = $company instanceof Company ? $company->id : $company;

        return $query->where($this->getTable().'.company_id', $companyId);
    }
}
