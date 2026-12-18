<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Company;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Development & testing sample data only.
 * Do NOT run in production environments.
 */
class DevelopmentSampleSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            return;
        }

        $superAdminRole = Role::where('slug', 'super_admin')->firstOrFail();
        $companyAdminRole = Role::where('slug', 'company_admin')->firstOrFail();
        $accountantRole = Role::where('slug', 'accountant')->firstOrFail();
        $viewerRole = Role::where('slug', 'viewer')->firstOrFail();

        $admin = User::updateOrCreate(
            ['email' => 'admin@vouchrflow.local'],
            [
                'name' => 'Aarav Mehta',
                'phone' => '+91 98200 11223',
                'password' => Hash::make('Password@123'),
                'global_role_id' => $superAdminRole->id,
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        $accountant = User::updateOrCreate(
            ['email' => 'accountant@vouchrflow.local'],
            [
                'name' => 'Priya Sharma',
                'phone' => '+91 98111 33445',
                'password' => Hash::make('Password@123'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        $viewer = User::updateOrCreate(
            ['email' => 'viewer@vouchrflow.local'],
            [
                'name' => 'Rohan Kulkarni',
                'phone' => '+91 98222 55667',
                'password' => Hash::make('Password@123'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        $companyA = Company::updateOrCreate(
            ['gstin' => '27AABCU9603R1ZM'],
            [
                'name' => 'Apex Industrial Solutions',
                'legal_business_name' => 'Apex Industrial Solutions Pvt. Ltd.',
                'pan' => 'AABCU9603R',
                'address' => '402, Trade Centre, Bandra Kurla Complex, Mumbai',
                'state' => 'Maharashtra',
                'country' => 'India',
                'financial_year' => '2026-2027',
                'currency' => 'INR',
                'contact_email' => 'accounts@apexindustrial.example',
                'contact_number' => '+91 22 4000 1234',
                'created_by' => $admin->id,
                'status' => 'active',
            ]
        );

        $companyB = Company::updateOrCreate(
            ['gstin' => '29AADCB2230M1Z2'],
            [
                'name' => 'Nimbus Tech Retail',
                'legal_business_name' => 'Nimbus Tech Retail LLP',
                'pan' => 'AADCB2230M',
                'address' => '18, Residency Road, Ashok Nagar, Bengaluru',
                'state' => 'Karnataka',
                'country' => 'India',
                'financial_year' => '2026-2027',
                'currency' => 'INR',
                'contact_email' => 'finance@nimbustech.example',
                'contact_number' => '+91 80 4123 9876',
                'created_by' => $admin->id,
                'status' => 'active',
            ]
        );

        $companyA->users()->syncWithoutDetaching([
            $admin->id => ['role_id' => $companyAdminRole->id, 'is_default' => true, 'status' => 'active', 'joined_at' => now()],
            $accountant->id => ['role_id' => $accountantRole->id, 'is_default' => true, 'status' => 'active', 'joined_at' => now()],
            $viewer->id => ['role_id' => $viewerRole->id, 'is_default' => true, 'status' => 'active', 'joined_at' => now()],
        ]);

        $companyB->users()->syncWithoutDetaching([
            $admin->id => ['role_id' => $companyAdminRole->id, 'is_default' => false, 'status' => 'active', 'joined_at' => now()],
            $accountant->id => ['role_id' => $accountantRole->id, 'is_default' => false, 'status' => 'active', 'joined_at' => now()],
        ]);

        $admin->forceFill(['current_company_id' => $companyA->id])->save();
        $accountant->forceFill(['current_company_id' => $companyA->id])->save();
        $viewer->forceFill(['current_company_id' => $companyA->id])->save();

        AuditLog::create([
            'user_id' => $admin->id,
            'company_id' => $companyA->id,
            'action' => 'company.seeded',
            'auditable_type' => Company::class,
            'auditable_id' => $companyA->id,
            'new_values' => ['name' => $companyA->name, 'gstin' => $companyA->gstin],
            'ip_address' => '127.0.0.1',
        ]);
    }
}
