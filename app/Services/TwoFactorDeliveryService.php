<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\TwoFactorCodeNotification;
use Illuminate\Support\Facades\Log;

class TwoFactorDeliveryService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {

    }
    public function send(User $user,string $code, string $channel)
    {
        if (in_array($channel, ['email', 'mail'], true)) {
            $user->notify(new TwoFactorCodeNotification($code));
            return;
            }

        if ($channel === 'sms') {
            Log::info("Sending SMS to {$user->name} with code: {$code}");
            return;
            }
        throw new \InvalidArgumentException('Unsupported 2FA channel.');  
    }
}
