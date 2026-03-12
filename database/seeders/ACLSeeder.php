<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Module;
use App\Models\Permission;

class ACLSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create Roles
        $superAdminRole = Role::create([
            'name' => 'Super Administrator',
            'slug' => 'super_admin',
            'description' => 'Company owner with full access'
        ]);

        $adminRole = Role::create([
            'name' => 'Administrator',
            'slug' => 'admin',
            'description' => 'Full system access'
        ]);

        $managerRole = Role::create([
            'name' => 'Manager',
            'slug' => 'manager',
            'description' => 'Limited management access'
        ]);

        $userRole = Role::create([
            'name' => 'User',
            'slug' => 'user',
            'description' => 'Basic user access'
        ]);

        // Create Modules
        $modules = [
            [
                'name' => 'Users',
                'slug' => 'users',
                'description' => 'User management'
            ],
            [
                'name' => 'Products',
                'slug' => 'products',
                'description' => 'Product management'
            ],
            [
                'name' => 'Roles',
                'slug' => 'roles',
                'description' => 'Role management'
            ],
            [
                'name' => 'Modules',
                'slug' => 'modules',
                'description' => 'Module management'
            ],
            [
                'name' => 'Permissions',
                'slug' => 'permissions',
                'description' => 'Permission management'
            ]
        ];

        $createdModules = [];
        foreach ($modules as $moduleData) {
            $createdModules[] = Module::create($moduleData);
        }

        // Create Permissions for each module
        $superAdminPermissions = [];
        $adminPermissions = [];
        $managerPermissions = [];
        $userPermissions = [];

        $crudActions = [
            ['action' => 'View', 'slug' => 'view'],
            ['action' => 'Create', 'slug' => 'create'],
            ['action' => 'Update', 'slug' => 'update'],
            ['action' => 'Delete', 'slug' => 'delete']
        ];

        foreach ($createdModules as $module) {
            foreach ($crudActions as $action) {
                $permission = Permission::create([
                    'module_id' => $module->id,
                    'name' => $action['action'] . ' ' . $module->name,
                    'slug' => $module->slug . '.' . $action['slug'],
                    'description' => 'Ability to ' . strtolower($action['action']) . ' ' . strtolower($module->name)
                ]);

                // Super Admin and Admin get all permissions
                $superAdminPermissions[] = $permission->id;
                $adminPermissions[] = $permission->id;

                // Manager gets all product permissions and view permissions for others
                if ($module->slug === 'products' || $action['slug'] === 'view') {
                    $managerPermissions[] = $permission->id;
                }

                // User gets only view permissions for products and users
                if ($action['slug'] === 'view' && in_array($module->slug, ['products', 'users'])) {
                    $userPermissions[] = $permission->id;
                }
            }
        }

        // Attach permissions to roles
        $superAdminRole->permissions()->sync($superAdminPermissions);
        $adminRole->permissions()->sync($adminPermissions);
        $managerRole->permissions()->sync($managerPermissions);
        $userRole->permissions()->sync($userPermissions);

        $this->command->info('ACL seeder completed successfully!');
        $this->command->info('Created ' . count($createdModules) . ' modules');
        $this->command->info('Created ' . count($superAdminPermissions) . ' permissions');
        $this->command->info('Created 4 roles: Super Admin, Admin, Manager, User');
    }
}
