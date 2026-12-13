<?php

namespace App\Services;

use App\Http\Requests\Api\V1\ResetPasswordRequest;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class PasswordResetService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {

    }

    public function sendResetLink(array $data): void
    {
        ResetPassword::createUrlUsing(
            fn($user, $token) => $token
        );

        Password::sendResetLink([
            'email' => $data['email'],
        ]);

    }
    public function resetPassword(array $data): bool
    {
        $status = Password::reset(
            $data,
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET;
    }
}
