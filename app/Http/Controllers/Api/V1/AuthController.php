<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\ForgotPasswordRequest;
use App\Http\Requests\Api\V1\RegisterRequest;
use App\Http\Requests\Api\V1\ResetPasswordRequest;
use App\Http\Requests\Api\V1\UpdateLocaleRequest;
use App\Http\Requests\Api\V1\VerifyTwoFactorRequest;
use App\Http\Resources\Api\V1\AuthResource;
use App\Http\Resources\Api\V1\UserResource;
use App\Models\TwoFactorChallenge;
use App\Services\AuthService;
use App\Services\PasswordResetService;
use App\Services\TwoFactorService;
use App\Services\UserPreferenceService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
public function __construct( private AuthService $auth_service,private PasswordResetService $password_reset_service, private UserPreferenceService $user_preference_service, private TwoFactorService $twoFactorService)
{
}

    public function register(RegisterRequest $request):AuthResource
    {
return new AuthResource($this->auth_service->register($request->validated()));
    }

    public function login(Request $request)
    {
    $result = $this->auth_service->login($request->only(['email', 'password']));
if ($result['requires_two_factor']) {
    return response()->json([
        'success' => true,
        'message' => 'Verification code sent.',
        'data' => [
            'requires_two_factor' => true,
            'challenge_id' => $result['challenge_id'],
        ],
    ]);
}
   return new AuthResource($result);


    }

    public function logout(Request $request)
    {
        $this->auth_service->logout($request->user());

        return response()->json(['message' => 'Logged out successfully.']);
    }

    public function me(Request $request):UserResource
    {
        return new UserResource($request->user());
    }
    public function forgotPassword(ForgotPasswordRequest $request)
    {
        $this->password_reset_service->sendResetLink($request->validated());
        return response()->json(['message' => 'Password reset link sent.']);

    }

    public function resetPassword(ResetPasswordRequest $request)
    {
        $data = $request->only(['token', 'email', 'password']);
        $status = $this->password_reset_service->resetPassword($data);

        if ($status) {
            return response()->json(['message' => 'Password reset successfully.']);
        } else {
            return response()->json(['message' => 'Failed to reset password.'], 400);
        }
    }

    public function updateLocale(UpdateLocaleRequest $request)
    {

        $this->user_preference_service->updateLocale($request->user(), $request->validated()['preferred_locale']);

        return response()->json(['message' => 'Locale updated successfully.']);
    }
    public function verifyTwoFactor(VerifyTwoFactorRequest $request)
    {



        $challenge_id = $request->validated('challenge_id');
        $code = $request->validated('code');

        $result = $this->auth_service->verifyTwoFactorChallenge(['challenge_id' => $challenge_id, 'code' => $code]);

        return response()->json(['message' => 'Two-factor authentication verified successfully.',
        'result'=>$result]);
    }



}
