<?php

namespace App\Services;

use App\Enums\Locale;
use App\Models\User;

class UserPreferenceService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {}
    

    public function updateLocale(User $user,string $locale)
    {
        $user->preferred_locale = Locale::from($locale);
        $user->save();
        return $user;
    }
}
