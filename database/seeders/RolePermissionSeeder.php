<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)
            ->forgetCachedPermissions();

        $permissions = [
            'dashboard.consulter',
            'femmes.consulter',
            'femmes.creer',
            'femmes.modifier',
            'femmes.supprimer',
            'femmes.valider',
            'territoires.gerer',
            'organisations.gerer',
            'utilisateurs.gerer',
            'roles.gerer',
            'rapports.consulter',
            'rapports.exporter',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        // Super administrateur
        Role::findOrCreate('super-administrateur', 'web')
            ->syncPermissions($permissions);

        // Responsables territoriaux
        $responsables = [
            'responsable-regional',
            'responsable-departemental',
            'responsable-arrondissement',
            'responsable-communal',
        ];

        foreach ($responsables as $nom) {

            Role::findOrCreate($nom, 'web')
                ->syncPermissions([
                    'dashboard.consulter',
                    'femmes.consulter',
                    'femmes.creer',
                    'femmes.modifier',
                    'femmes.valider',
                    'rapports.consulter',
                ]);
        }

        // Agent recenseur
        Role::findOrCreate('agent-recenseur', 'web')
            ->syncPermissions([
                'dashboard.consulter',
                'femmes.consulter',
                'femmes.creer',
                'femmes.modifier',
            ]);

        app(PermissionRegistrar::class)
            ->forgetCachedPermissions();
    }
}