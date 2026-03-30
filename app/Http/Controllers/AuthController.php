<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AuthService;
use App\Notifications\TwoFactorCodeNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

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
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out successfully'], 200);
    }

    public function logoutAll(Request $request)
    {
        $request->user()->tokens()->delete();
        return response()->json(['message' => 'Logged out from all devices successfully'], 200);
    }

    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email']);
        try {
            $status = Password::sendResetLink($request->only('email'));
            if ($status === Password::RESET_LINK_SENT) {
                return response()->json(['message' => 'Password reset link sent to your email'], 200);
            }
            return response()->json(['message' => 'Unable to send reset link', 'status' => __($status)], 500);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Unable to send reset link', 'error' => $e->getMessage()], 500);
        }
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill(['password' => Hash::make($password)])->setRememberToken(Str::random(60));
                $user->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? response()->json(['message' => 'Password has been reset successfully'], 200)
            : response()->json(['message' => 'Failed to reset password', 'error' => __($status)], 400);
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

        $token = $user->createToken('auth_token', ['*'])->plainTextToken;

        return response()->json([
            'status'       => true,
            'access_token' => $token,
            'user'         => $user,
        ], 200);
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
}