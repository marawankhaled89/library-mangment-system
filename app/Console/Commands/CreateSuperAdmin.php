<?php

namespace App\Console\Commands;

use App\Enums\RoleEnum;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

#[Signature('app:create-super-admin')]
#[Description('Command description')]
class CreateSuperAdmin extends Command
{
        protected $signature = 'app:create-super-admin';
        protected $description = 'Create the first super admin user';


    public function handle():int
    {
if (User::role(RoleEnum::SUPERADMIN->value)->exists()) {
            $this->error('A super admin already exists.');
            return self::FAILURE; 
        }

        $name = $this->ask('Enter the name of the super admin');
        $email = $this->ask('Enter the email of the super admin');
        $password = $this->secret('Enter the password of the super admin');

        if (! $name || ! filter_var($email, FILTER_VALIDATE_EMAIL)
        || ! $password || strlen($password) < 8) {
            $this->error('Invalid account information.');

            return self::FAILURE;
        }
        DB::transaction(function () use ($name, $email, $password) {
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => bcrypt($password),
            ]);

            $user->assignRole(RoleEnum::SUPERADMIN->value);
        });


        $this->info('Super admin created successfully.');
        return self::SUCCESS; 
    }
}
