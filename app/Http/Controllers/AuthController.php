<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AuthService;
use App\Notifications\TwoFactorCodeNotification;
use Laravel\Socialite\Facades\Socialite; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\RefreshToken as RefreshTokenModel;

class AuthController extends Controller
{
    public function __construct(private AuthService $authService) {}

    public function createUser(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'username'   => 'required|string|unique:users',
            'email'      => 'required|email|unique:users',
            'phone'      => 'required|string|unique:users',
            'role'       => 'required|string|in:supervisor,labo_director,labo_assistant,admin',
        ]);

        return response()->json($this->authService->createUser($validated), 201);
    }

    public function login(Request $request)
    {
        $result   = $this->authService->attemptUserLogin($request->only('email', 'password'));
        $httpCode = ($result['code'] ?? 200);
        if ($httpCode < 100 || $httpCode > 599) $httpCode = 200;
        return response()->json($result, $httpCode);
    }

    public function me(Request $request)
    {
        return response()->json(['user' => $request->user()], 200);
    }

    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'sometimes|string|max:255',
            'last_name'  => 'sometimes|string|max:255',
            'email'      => 'sometimes|email|unique:users,email,' . $request->user()->id,
            'phone'      => 'sometimes|string|unique:users,phone,' . $request->user()->id,
        ]);
        $request->user()->update($validated);
        return response()->json(['message' => 'Profile updated successfully', 'user' => $request->user()], 200);
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'new_password'     => 'required|string|min:8|confirmed',
        ]);

        $user = $request->user();
        if (!Hash::check($request->current_password, $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => ['The provided password does not match our records.'],
            ]);
        }

        $user->password               = Hash::make($request->new_password);
        $user->password_changed_at    = now();
        $user->reinitialized_password = true;
        $user->save();

        return response()->json(['message' => 'Password changed successfully', 'status' => 'success'], 200);
    }

    public function logout(Request $request)
{
    $user = $request->user();

    // Revoke Sanctum access token
    $user->currentAccessToken()->delete();

    // Revoke refresh token
    RefreshTokenModel::where('user_id', $user->id)->delete();

    return response()->json(['message' => 'Logged out successfully'], 200);
}
 
    public function refresh(Request $request)
{
    $request->validate([
        'refresh_token' => 'required|string',
    ]);

    $hashed = hash('sha256', $request->refresh_token);
    $stored = RefreshTokenModel::where('token_hash', $hashed)->first();

    // Not found → possible reuse attack
    if (!$stored) {
        return response()->json(['status' => false, 'message' => 'Invalid refresh token'], 401);
    }

    // Expired
    if ($stored->expires_at->isPast()) {
        $stored->delete();
        return response()->json(['status' => false, 'message' => 'Refresh token expired, please log in again'], 401);
    }

    $user = $stored->user;

    // Rotate: delete old, issue new pair
    $stored->delete();
    $user->tokens()->where('name', 'auth_token')->delete(); // revoke old access tokens

    $result = $this->authService->generateNewTokenPair($user);

    return response()->json($result, 200);
}

    public function logoutAll(Request $request)
{
    $user = $request->user();
    $user->tokens()->delete();
    RefreshTokenModel::where('user_id', $user->id)->delete();
    return response()->json(['message' => 'Logged out from all devices successfully'], 200);
}

    public function forgotPassword(Request $request)
{
    $request->validate(['email' => 'required|email|exists:users,email']);

    $user = User::where('email', $request->email)->first();

    $user->generateTwoFactorCode();
    $user->notify(new TwoFactorCodeNotification((string) $user->two_factor_code));

    return response()->json([
        'status'  => true,
        'message' => 'A password reset code has been sent to your email',
    ], 200);
}

    public function verifyForgotPasswordOtp(Request $request)
{
    $request->validate([
        'email' => 'required|email|exists:users,email',
        'code'  => 'required|string',
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user->two_factor_code || $request->code != $user->two_factor_code) {
        return response()->json(['status' => false, 'message' => 'Invalid OTP code'], 401);
    }

    if (now()->isAfter($user->two_factor_expires_at)) {
        return response()->json(['status' => false, 'message' => 'OTP code has expired'], 401);
    }

    // Don't reset the code yet — keep it alive until password is actually reset
    return response()->json([
        'status'  => true,
        'message' => 'OTP verified. You may now reset your password.',
        'email'   => $user->email,
        'token'   => $user->two_factor_code, // used as a temporary proof token
    ], 200);
}

    public function resetPassword(Request $request)
{
    $request->validate([
        'email'                 => 'required|email|exists:users,email',
        'code'                  => 'required|string',
        'password'              => 'required|min:8|confirmed',
        'password_confirmation' => 'required',
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user->two_factor_code || $request->code != $user->two_factor_code) {
        return response()->json(['status' => false, 'message' => 'Invalid or expired OTP code'], 401);
    }

    if (now()->isAfter($user->two_factor_expires_at)) {
        return response()->json(['status' => false, 'message' => 'OTP code has expired'], 401);
    }

    $user->password               = Hash::make($request->password);
    $user->reinitialized_password = true;
    $user->password_changed_at    = now();
    $user->resetTwoFactorCode();  // clears the OTP after use
    $user->save();

    return response()->json(['status' => true, 'message' => 'Password has been reset successfully'], 200);
}

    public function deleteAccount(Request $request)
    {
        $request->validate(['password' => 'required']);
        if (!Hash::check($request->password, $request->user()->password)) {
            return response()->json(['message' => 'Password is incorrect'], 422);
        }
        $user = $request->user();
        $user->tokens()->delete();
        $user->delete();
        return response()->json(['message' => 'Account deleted successfully'], 200);
    }

    public function verifyTwoFactor(Request $request)
{
    $request->validate([
        'email' => 'required|email|exists:users,email',
        'code'  => 'required|string',
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user->two_factor_code || $request->code != $user->two_factor_code) {
        return response()->json(['status' => false, 'message' => 'Invalid verification code'], 401);
    }

    if (now()->isAfter($user->two_factor_expires_at)) {
        return response()->json(['status' => false, 'message' => 'Verification code has expired'], 401);
    }

    $user->resetTwoFactorCode();

    // ↓ Only these two lines changed
    $result = $this->authService->generateNewTokenPair($user);
    return response()->json(['status' => true, ...$result], 200);
}

    public function resendTwoFactor(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user->two_factor_enabled) {
            return response()->json(['status' => false, 'message' => '2FA is not enabled for this account'], 400);
        }

        $user->generateTwoFactorCode();
        $user->notify(new TwoFactorCodeNotification((string) $user->two_factor_code));

        return response()->json([
            'status'  => true,
            'message' => 'A new verification code has been sent to your email',
        ], 200);
    }

    public function redirectToGoogle()
{
    $url = \Laravel\Socialite\Facades\Socialite::driver('google')
        ->stateless()
        ->redirect()
        ->getTargetUrl();

    return response()->json(['url' => $url]);
}

public function handleGoogleCallback()
{
    try {
        $googleUser = \Laravel\Socialite\Facades\Socialite::driver('google')
            ->stateless()
            ->user();

        $user = User::where('email', $googleUser->getEmail())->first();

        if (!$user) {
            return response()->json([
                'status'  => false,
                'message' => 'No account found with this Google email. Please contact your administrator.',
            ], 404);
        }

        if (!$user->is_active) {
            return response()->json([
                'status'  => false,
                'message' => 'Your account is inactive.',
            ], 403);
        }

        $token = $user->createToken('auth_token', ['*'])->plainTextToken;

        return response()->json([
            'status'       => true,
            'access_token' => $token,
            'user'         => $user,
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status'  => false,
            'message' => 'Google authentication failed',
            'error'   => $e->getMessage(),
        ], 500);
    }
}
}