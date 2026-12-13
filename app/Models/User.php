<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Enums\Locale;
use App\Enums\TwoFactorChannel;
use App\Notifications\ResetPasswordNotification;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

#[Fillable([
    'name',
    'email',
    'password',
    'preferred_locale',
])]
#[Hidden([
    'password',
    'remember_token',
    'phone_number',
    'pending_phone_number',
    'phone_verified_at',
    'two_factor_enabled',
    'two_factor_channel',
])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasApiTokens,HasRoles;

    
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'preferred_locale' => Locale::class,
            'phone_verified_at' => 'immutable_datetime',
            'two_factor_enabled' => 'boolean',
            'two_factor_channel' => TwoFactorChannel::class,
        ];
    }

    public function isTwoFactorEnabled(string $token): void
    {
         $this->notify(new ResetPasswordNotification($token));
    }
    public function twoFactorChallenges()
    {
        return $this->hasMany(TwoFactorChallenge::class);
    }
}
