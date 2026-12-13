<?php

namespace App\Services;

use App\Models\TwoFactorChallenge;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class TwoFactorService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        
    }
    public function createChallenge(User $user):array
    {
    return DB::transaction(function () use ($user) {
        $user->twoFactorChallenges()->whereNull('used_at')->update(['used_at' => now()] );
        $code =(string) random_int(100000, 999999);
        $challenge = $user->twoFactorChallenges()->create([
            'challenge_id' => (string) Str::uuid(),
            'code_hash' => Hash::make($code),
            'channel' => ($user->two_factor_channel ?? \App\Enums\TwoFactorChannel::EMAIL)->value,
            'expires_at' => now()->addMinutes(100000000000),
            'attempts' => 0,
        ]);
        return[
            'code' => $code,
            'challenge_id' => $challenge->id,
            'expires_at' => now()->addMinutes(10),
        ];
 });
    }
 public function verifyChallenge( string $challenge_id, string $code)
    {
        $result= DB::transaction(function () use ( $challenge_id, $code) {
            $challenge = TwoFactorChallenge::where('id', $challenge_id)
                ->lockForUpdate()
                ->first();
            if (!$challenge|| $challenge->used_at) {
//   
            throw ValidationException::withMessages([
                'code' => ['The verification code is invalid or expired. ' ],

            
            ]); }          
                
            if ($challenge->attempts >= 5) {
                throw ValidationException::withMessages([
                    'code' => ['Too many attempts. Request a new code.'],
                ]);
            }
            if (!Hash::check($code, $challenge->code_hash)) {
                 $challenge->increment('attempts');

                throw ValidationException::withMessages([
                    'code' => ['The verification code is incorrect.'],
                ]);
            }
            $challenge->update(['used_at' => now()]);
            return ['user' => $challenge->user];
        });

        if(isset($result['error'])) {
            throw ValidationException::withMessages([
                'error' => $result['error']
            ]);
        }
        return  $result['user'];
 
    }




}