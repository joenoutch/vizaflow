<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        // Nettoyage (optionnel en dev)
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 1) Permissions (par domaine)
        $permissions = [
            // Dashboard & logs
            'dashboard.view',
            'activity_logs.view',

            // Agences
            'agencies.view_any',
            'agencies.view',
            'agencies.create',
            'agencies.update',
            'agencies.delete',

            // Utilisateurs
            'users.view_any',
            'users.view',
            'users.create',
            'users.update',
            'users.delete',

            // Pays
            'countries.view_any',
            'countries.manage',

            // Types de visa
            'visa_types.view_any',
            'visa_types.manage',

            // Applications
            'applications.view_any',
            'applications.view_agency',
            'applications.view_own',
            'applications.create',
            'applications.update',
            'applications.delete',

            // Rendez-vous
            'appointments.view_any',
            'appointments.view_agency',
            'appointments.create',
            'appointments.update',
            'appointments.delete',

            // Paiements
            'payments.view_any',
            'payments.view_agency',
            'payments.create',
            'payments.refund',
            'payments.export',

            // Rapports / exports
            'reports.view',
            'reports.export',

            // Paramétrage système
            'settings.manage',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(
                ['name' => $perm, 'guard_name' => 'web']
            );
        }

        // 2) Rôles
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $agencyAdmin = Role::firstOrCreate(['name' => 'agency_admin', 'guard_name' => 'web']);
        $agent = Role::firstOrCreate(['name' => 'agent', 'guard_name' => 'web']);
        $accountant = Role::firstOrCreate(['name' => 'accountant', 'guard_name' => 'web']);
        $auditor = Role::firstOrCreate(['name' => 'auditor', 'guard_name' => 'web']);

        // 3) Attribution des permissions par rôle

        // 🔵 SUPER ADMIN : tout
        $superAdmin->givePermissionTo(Permission::all());

        // 🟢 AGENCY ADMIN : gère son agence et son équipe
        $agencyAdmin->givePermissionTo([
            'dashboard.view',
            'activity_logs.view',

            'agencies.view',
            'users.view_any',
            'users.view',
            'users.create',
            'users.update',

            'applications.view_agency',
            'applications.create',
            'applications.update',

            'appointments.view_agency',
            'appointments.create',
            'appointments.update',

            'payments.view_agency',
            'payments.create',
            'payments.export',

            'reports.view',
            'reports.export',
        ]);

        // 🟡 AGENT : gère ses dossiers & ses RDV
        $agent->givePermissionTo([
            'dashboard.view',

            'applications.view_own',
            'applications.create',
            'applications.update',

            'appointments.view_agency',
            'appointments.create',
            'appointments.update',

            'payments.view_agency',
        ]);

        // 🧮 COMPTABLE : focus paiements & rapports
        $accountant->givePermissionTo([
            'dashboard.view',
            'payments.view_agency',
            'payments.export',
            'reports.view',
            'reports.export',
        ]);

        // 📊 AUDITEUR : lecture only + exports
        $auditor->givePermissionTo([
            'dashboard.view',
            'activity_logs.view',
            'applications.view_agency',
            'payments.view_agency',
            'reports.view',
            'reports.export',
        ]);

        // 4) Affecter le rôle super_admin à ton compte principal (à adapter)
        $mainUser = User::where('email', 'superadmin@vizaflow.cm')->first();

        if ($mainUser) {
            $mainUser->syncRoles([$superAdmin]);
        }
    }
}
