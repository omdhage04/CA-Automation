<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CompanyService
{
    public function __construct(
        private readonly AuditLogService $auditLog
    ) {}

    public function create(User $owner, array $data): Company
    {
        return DB::transaction(function () use ($owner, $data) {
            $company = Company::create([
                ...$data,
                'created_by' => $owner->id,
                'status' => $data['status'] ?? 'active',
            ]);

            $adminRole = Role::where('slug', 'company_admin')->firstOrFail();

            $company->users()->attach($owner->id, [
                'role_id' => $adminRole->id,
                'is_default' => ! $owner->current_company_id,
                'status' => 'active',
                'joined_at' => now(),
            ]);

            $owner->forceFill(['current_company_id' => $company->id])->save();

            $this->auditLog->log(
                action: 'company.created',
                auditable: $company,
                newValues: $company->only([
                    'name', 'legal_business_name', 'gstin', 'pan', 'state', 'financial_year', 'currency',
                ]),
                companyId: $company->id,
                userId: $owner->id
            );

            return $company;
        });
    }

    public function update(Company $company, array $data, User $actor): Company
    {
        return DB::transaction(function () use ($company, $data, $actor) {
            $oldValues = $company->only(array_keys($data));

            $company->update($data);

            $this->auditLog->log(
                action: 'company.updated',
                auditable: $company,
                oldValues: $oldValues,
                newValues: $company->only(array_keys($data)),
                companyId: $company->id,
                userId: $actor->id
            );

            return $company->fresh();
        });
    }

    public function delete(Company $company, User $actor): void
    {
        DB::transaction(function () use ($company, $actor) {
            $snapshot = $company->only(['id', 'name', 'gstin', 'pan']);

            // Detach users whose active company is this deleted company
            User::where('current_company_id', $company->id)
                ->update(['current_company_id' => null]);

            $company->delete();

            $this->auditLog->log(
                action: 'company.deleted',
                auditable: $company,
                oldValues: $snapshot,
                companyId: $company->id,
                userId: $actor->id
            );
        });
    }

    public function switchActiveCompany(User $user, Company $company): void
    {
        if (! $user->hasAccessToCompany($company)) {
            abort(403, 'You do not have access to this company.');
        }

        $previousCompanyId = $user->current_company_id;
        $user->forceFill(['current_company_id' => $company->id])->save();

        $this->auditLog->log(
            action: 'company.switched',
            auditable: $company,
            oldValues: ['current_company_id' => $previousCompanyId],
            newValues: ['current_company_id' => $company->id],
            companyId: $company->id,
            userId: $user->id
        );
    }
}
