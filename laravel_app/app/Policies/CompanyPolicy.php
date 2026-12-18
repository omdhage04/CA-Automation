<?php

namespace App\Policies;

use App\Models\Company;
use App\Models\User;

class CompanyPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Company $company): bool
    {
        return $user->hasAccessToCompany($company);
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Company $company): bool
    {
        return $user->hasCompanyPermission('companies.update', $company);
    }

    public function delete(User $user, Company $company): bool
    {
        return $user->hasCompanyPermission('companies.delete', $company);
    }

    public function manageUsers(User $user, Company $company): bool
    {
        return $user->hasCompanyPermission('companies.manage_users', $company);
    }
}
