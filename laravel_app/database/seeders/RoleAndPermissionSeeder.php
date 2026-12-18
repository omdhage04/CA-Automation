<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // Dashboard
            ['slug' => 'dashboard.view', 'name' => 'View Dashboard', 'module' => 'dashboard'],

            // Companies
            ['slug' => 'companies.view', 'name' => 'View Companies', 'module' => 'companies'],
            ['slug' => 'companies.create', 'name' => 'Create Companies', 'module' => 'companies'],
            ['slug' => 'companies.update', 'name' => 'Update Companies', 'module' => 'companies'],
            ['slug' => 'companies.delete', 'name' => 'Delete Companies', 'module' => 'companies'],
            ['slug' => 'companies.manage_users', 'name' => 'Manage Company Users', 'module' => 'companies'],

            // Statements
            ['slug' => 'statements.view', 'name' => 'View Bank Statements', 'module' => 'statements'],
            ['slug' => 'statements.upload', 'name' => 'Upload Bank Statements', 'module' => 'statements'],
            ['slug' => 'statements.delete', 'name' => 'Delete Bank Statements', 'module' => 'statements'],

            // Transactions
            ['slug' => 'transactions.view', 'name' => 'View Transactions', 'module' => 'transactions'],
            ['slug' => 'transactions.update', 'name' => 'Edit Transactions', 'module' => 'transactions'],
            ['slug' => 'transactions.approve', 'name' => 'Approve/Reject Transactions', 'module' => 'transactions'],
            ['slug' => 'transactions.delete', 'name' => 'Delete Transactions', 'module' => 'transactions'],

            // Ledgers
            ['slug' => 'ledgers.view', 'name' => 'View Ledgers', 'module' => 'ledgers'],
            ['slug' => 'ledgers.manage', 'name' => 'Create/Update/Delete Ledgers', 'module' => 'ledgers'],

            // Vouchers
            ['slug' => 'vouchers.view', 'name' => 'View Vouchers', 'module' => 'vouchers'],
            ['slug' => 'vouchers.create', 'name' => 'Create Vouchers', 'module' => 'vouchers'],
            ['slug' => 'vouchers.approve', 'name' => 'Approve/Reject Vouchers', 'module' => 'vouchers'],
            ['slug' => 'vouchers.export', 'name' => 'Export Vouchers to Tally XML', 'module' => 'vouchers'],

            // Reconciliation & GST & Reports
            ['slug' => 'reconciliation.manage', 'name' => 'Manage Bank Reconciliation', 'module' => 'reconciliation'],
            ['slug' => 'gst.manage', 'name' => 'Manage GST & Invoices', 'module' => 'gst'],
            ['slug' => 'reports.view', 'name' => 'View Financial Reports', 'module' => 'reports'],
            ['slug' => 'reports.export', 'name' => 'Export Financial Reports', 'module' => 'reports'],

            // Audit & Settings
            ['slug' => 'audit_logs.view', 'name' => 'View Audit Logs', 'module' => 'audit'],
            ['slug' => 'settings.manage', 'name' => 'Manage Settings & Subscription', 'module' => 'settings'],
        ];

        $permissionIds = [];
        foreach ($permissions as $item) {
            $permission = Permission::updateOrCreate(
                ['slug' => $item['slug']],
                ['name' => $item['name'], 'module' => $item['module']]
            );
            $permissionIds[$item['slug']] = $permission->id;
        }

        $roles = [
            'super_admin' => [
                'name' => 'Super Admin',
                'description' => 'Full platform access across all companies and system settings.',
                'is_system' => true,
                'permissions' => array_keys($permissionIds),
            ],
            'company_admin' => [
                'name' => 'Company Admin',
                'description' => 'Full access to assigned company data, users, ledgers, vouchers, and exports.',
                'is_system' => true,
                'permissions' => array_keys($permissionIds),
            ],
            'accountant' => [
                'name' => 'Accountant',
                'description' => 'Can upload statements, manage transactions, ledgers, vouchers, reconciliation, and reports.',
                'is_system' => true,
                'permissions' => [
                    'dashboard.view',
                    'companies.view',
                    'statements.view', 'statements.upload',
                    'transactions.view', 'transactions.update', 'transactions.approve',
                    'ledgers.view', 'ledgers.manage',
                    'vouchers.view', 'vouchers.create', 'vouchers.approve', 'vouchers.export',
                    'reconciliation.manage',
                    'gst.manage',
                    'reports.view', 'reports.export',
                ],
            ],
            'viewer' => [
                'name' => 'Viewer',
                'description' => 'Read-only access to dashboards, transactions, vouchers, ledgers, and reports.',
                'is_system' => true,
                'permissions' => [
                    'dashboard.view',
                    'companies.view',
                    'statements.view',
                    'transactions.view',
                    'ledgers.view',
                    'vouchers.view',
                    'reports.view',
                ],
            ],
        ];

        foreach ($roles as $slug => $config) {
            $role = Role::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $config['name'],
                    'description' => $config['description'],
                    'is_system' => $config['is_system'],
                ]
            );

            $syncIds = array_map(fn ($p) => $permissionIds[$p], $config['permissions']);
            $role->permissions()->sync($syncIds);
        }
    }
}
