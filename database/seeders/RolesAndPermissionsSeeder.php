<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['MEMBER', 'NEB-DIRECTOR', 'NEB-FINANCE', 'NEB-ICT', 'CHAP-CHAIR', 'CHAP-SECRETARY'] as $roleName) {
            Role::findOrCreate($roleName, 'web');
        }

        $adminPermissions = collect([
            'manage users',
            'assist member verification',
            'manage missions',
        ])->map(fn (string $name) => Permission::findOrCreate($name, 'web'));

        Role::findOrCreate('NEB-ICT', 'web')->syncPermissions($adminPermissions);

        $memberRole = Role::findOrCreate('MEMBER', 'web');

        User::query()
            ->whereDoesntHave('roles')
            ->chunkById(100, function ($users) use ($memberRole): void {
                foreach ($users as $user) {
                    $user->assignRole($memberRole);
                }
            });
    }
}
