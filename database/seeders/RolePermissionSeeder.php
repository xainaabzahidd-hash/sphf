<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Basic permissions
        $basicPermissionsWeb = [
            'dashboard',
            'financial progress',
            'wc gis dashboard',
            'wst gis dashboard',
            'watercourse',
            'watercourse stuckups',
            'watercourse dataset',
            'wst',
            'wst dataset',
            'pll',
            'pll dataset',
            'meie',
            'meie dataset',
            'nwmc',
            'reports',
            'data export'
        ];

        // CRUD permissions for Step 2 (Forms)
        $formPermissionsWeb = [
            'zone view',
            'zone create',
            'zone edit',
            'zone delete',
            'division view',
            'division create',
            'division edit',
            'division delete',
            'district view',
            'district create',
            'district edit',
            'district delete',
            'tehsil view',
            'tehsil create',
            'tehsil edit',
            'tehsil delete',
            'Type of lining view',
            'Type of lining create',
            'Type of lining edit',
            'Type of lining delete',
            'Irrigation source view',
            'Irrigation source create',
            'Irrigation source edit',
            'Irrigation source delete',
            'watercourse view',
            'watercourse create',
            'watercourse edit',
            'watercourse delete',
            'wst view',
            'wst create',
            'wst edit',
            'wst delete',
            'pll view',
            'pll create',
            'pll edit',
            'pll delete',
            'import view',
            'import create',
            'import edit',
            'import delete',
            'role view',
            'role create',
            'role edit',
            'role delete',
            'user view',
            'user create',
            'user edit',
            'user delete',
            'report view',
            'report create',
            'report edit',
            'report delete'
        ];

        $formPermissionsApp = [
            'watercourse app view',
            'watercourse app create',
            'watercourse app edit',
            'watercourse app delete',
            'wst app view',
            'wst app create',
            'wst app edit',
            'wst app delete',
            'pll app view',
            'pll app create',
            'pll app edit',
            'pll app delete',
        ];


        // --- Insert Web permissions ---
        foreach ($basicPermissionsWeb as $perm) {
            Permission::firstOrCreate(
                [
                    'name' => $perm,
                    'guard_name' => 'web',
                    'platform' => 'web', // include in attributes
                ],
                ['type' => 'screen']
            );
        }

        foreach ($formPermissionsWeb as $perm) {
            Permission::firstOrCreate(
                [
                    'name' => $perm,
                    'guard_name' => 'web',
                    'platform' => 'web', // include in attributes
                ],
                ['type' => 'form']
            );
        }

        // --- Insert App permissions ---
        foreach ($formPermissionsApp as $perm) {
            Permission::firstOrCreate(
                [
                    'name' => $perm,
                    'guard_name' => 'web',  // Spatie guard
                    'platform' => 'app',    // include in attributes
                ],
                ['type' => 'form']
            );
        }



        // Store SCREEN permissions
        // foreach ($basicPermissions as $permission) {
        //     Permission::firstOrCreate(
        //         ['name' => $permission, 'guard_name' => 'web'],
        //         ['type' => 'screen']
        //     );
        // }

        // Store FORM permissions
        // foreach ($formPermissions as $permission) {
        //     Permission::firstOrCreate(
        //         ['name' => $permission, 'guard_name' => 'web'],
        //         ['type' => 'form']
        //     );
        // }

        // Create Admin role if not exist
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);

        // Assign ALL permissions to Admin

        $adminRole->syncPermissions(Permission::pluck('name')->toArray());
    }
}
