<?php

namespace App\Services;

use App\Enums\RoleEnum;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class StaffService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {}
    
     public function createStaff(array $data,RoleEnum $role){
        $user = User::create($data);
        $user->assignRole($role->value);

        return $user;
     }





    public function createLibrarian(array $data)
    {
        return $this->createStaff($data, RoleEnum::LIBRARIAN);
    }
    public function createAdmin(array $data)
    {
        return $this->createStaff($data, RoleEnum::ADMIN);
    }

    public function deleteSuperAdmin(User $data)
    {
        DB::transaction(function() use ($data) {
$superAdmins = User::role(RoleEnum::SUPERADMIN->value)->lockForUpdate()->get();

            if ($superAdmins <=1) {
                throw new \Exception('Cannot delete the last superadmin.');
            }
            $data->removeRole(RoleEnum::SUPERADMIN->value);
        });
    }
}
