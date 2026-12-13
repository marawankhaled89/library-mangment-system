<?php

namespace App\Services;

use App\Enums\RoleEnum;
use App\Enums\TwoFactorChannel;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    /**
     * Create a new class instance.
     */
    public function __construct(private TwoFactorDeliveryService $twoFactorDeliveryService,
    private TwoFactorService $twoFactorService)
    {
    
    }


    public function register(array $data)
    {
  $user= DB::transaction(function () use ($data) {
        $user = User::create($data);
        $user->assignRole(RoleEnum::MEMBER->value);


            return $user;
        });
    $token = $user->createToken('member_token')->plainTextToken;

        return ['user' => $user, 'token' => $token];
    }

    public function login(array $data)
    {       
        $user = User::where('email', $data['email'])->first();

    
    if (!$user || !Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);        }
        
    if ( $user->two_factor_enabled) {
        $channel = $user->two_factor_channel ?? TwoFactorChannel::EMAIL;

        if($channel === TwoFactorChannel::SMS && !$user->phone_verified_at){
                        throw new \DomainException(
                'Your phone number must be verified.'
            );
        } 
      $challenge = $this->twoFactorService->createChallenge($user);
           $this->twoFactorDeliveryService->send(
            $user,
            $challenge['code'],
            $channel->value
        );
        return [
            'requires_two_factor' => true,
            'challenge_id' => $challenge['challenge_id'],
        ];
    }

    
         $token = $user->createToken('member_token')->plainTextToken;

        return [ 'requires_two_factor' => false, 'user' => $user, 'token' => $token];
    }


    public function verifyTwoFactorChallenge(array $data)
    {

    
        $user = $this->twoFactorService->verifyChallenge($data['challenge_id'], $data['code']);

        // if(isset($result['error'])) {
        //     throw ValidationException::withMessages([
        //         'error' => $result['error']
        //     ]);
        // }

    
        $token = $user->createToken('member_token')->plainTextToken;

        return ['user' => $user, 'token' => $token];
    }

    public function logout(User $user)
    {
        $user->tokens()->delete();
    }
}

