<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'global_role_id',
        'current_company_id',
        'avatar_path',
        'is_active',
        'last_login_at',
        'last_login_ip',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function globalRole(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'global_role_id');
    }

    public function currentCompany(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'current_company_id');
    }

    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class, 'company_users')
            ->withPivot(['role_id', 'is_default', 'status', 'joined_at'])
            ->withTimestamps();
    }

    public function companyMemberships(): HasMany
    {
        return $this->hasMany(CompanyUser::class);
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    public function isSuperAdmin(): bool
    {
        return $this->globalRole?->slug === 'super_admin';
    }

    public function hasAccessToCompany(int|Company $company): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        $companyId = $company instanceof Company ? $company->id : $company;

        return $this->companies()
            ->where('companies.id', $companyId)
            ->wherePivot('status', 'active')
            ->exists();
    }

    public function roleForCompany(int|Company $company): ?Role
    {
        $companyId = $company instanceof Company ? $company->id : $company;

        $membership = $this->companyMemberships()
            ->with('role.permissions')
            ->where('company_id', $companyId)
            ->where('status', 'active')
            ->first();

        return $membership?->role;
    }

    public function hasCompanyPermission(string $permissionSlug, int|Company|null $company = null): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        $targetCompany = $company ?? $this->currentCompany;
        if (! $targetCompany) {
            return false;
        }

        $role = $this->roleForCompany($targetCompany);

        return $role ? $role->hasPermission($permissionSlug) : false;
    }

    public function accessibleCompanies()
    {
        if ($this->isSuperAdmin()) {
            return Company::query()->where('status', 'active')->orderBy('name');
        }

        return $this->companies()
            ->where('companies.status', 'active')
            ->wherePivot('status', 'active')
            ->orderBy('companies.name');
    }
}
