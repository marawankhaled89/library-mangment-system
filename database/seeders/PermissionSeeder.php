<?php

namespace Database\Seeders;

use App\Enums\PermissionEnum;
use App\Enums\RoleEnum;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
      app()[PermissionRegistrar::class]->forgetCachedPermissions();
      foreach (PermissionEnum::cases() as $permission) {
            Permission::findOrCreate($permission->value, 'web');
        }
        $adminRole = Role::findByName(RoleEnum::ADMIN->value, 'web');
        $librarianRole = Role::findByName(RoleEnum::LIBRARIAN->value, 'web');
        $memberRole = Role::findByName(RoleEnum::MEMBER->value, 'web');

        $adminRole->givePermissionTo([
            PermissionEnum::ManageSuppliers->value,
            PermissionEnum::ManagePlans->value,
            PermissionEnum::ManageCategories->value,
            PermissionEnum::ManageSettings->value,
            PermissionEnum::ManageLibrarians->value,
            PermissionEnum::AuditLedger->value,]);
        $librarianRole->givePermissionTo([
            PermissionEnum::UsePos->value,
            PermissionEnum::ManageBorrowings->value,
            PermissionEnum::ManageReturns->value,
            PermissionEnum::ManageReservations->value,
            PermissionEnum::AdjustStock->value,
            PermissionEnum::ManageCashDrawer->value,
        ]);
        $memberRole->givePermissionTo([
            PermissionEnum::BrowseCatalogue->value,
            PermissionEnum::CreateReservations->value,
            PermissionEnum::PlaceOrders->value,
            PermissionEnum::ViewOwnRecords->value,
        ]);
    }
}
