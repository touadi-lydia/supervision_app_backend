<?php

namespace App\Services;

use App\Models\RefreshToken;
use App\Models\User;
use App\Notifications\TwoFactorCodeNotification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str; 

class AuthService
{
    private const DEFAULT_PASSWORD = 'TempPassword@123';

    public function attemptUserLogin(array $credentials): array
    {
        if (empty($credentials['email']) || empty($credentials['password'])) {
            return ['status' => false, 'message' => 'Email and password are required', 'code' => 422];
        }

        $user = User::where('email', $credentials['email'])
            ->orWhere('username', $credentials['email'])
            ->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return ['status' => false, 'message' => 'Invalid credentials', 'code' => 401];
        }

        if (!$user->is_active) {
            return ['status' => false, 'message' => 'Account disabled', 'code' => 403];
        }

        if (!$user->reinitialized_password && Hash::check(self::DEFAULT_PASSWORD, $user->password)) {
            $token = $user->createToken('auth_token', ['change-password'])->plainTextToken;
            return ['status' => 'password_change_required', 'access_token' => $token, 'code' => 403];
        }

        if ($user->two_factor_enabled) {
            $user->generateTwoFactorCode();
            $user->notify(new TwoFactorCodeNotification((string) $user->two_factor_code));
            return ['status' => '2fa_required', 'message' => 'A verification code has been sent to your email', 'code' => 200];
        }

        return $this->generateToken($user);
    }

    private function generateToken(User $user): array
{
    // Access token via Sanctum (short-lived — 15 min via expiration or keep as-is)
    $accessToken = $user->createToken('auth_token', ['*'])->plainTextToken;

    // Refresh token — random, hashed before storing
    $rawRefreshToken  = Str::random(80);
    $hashedToken      = hash('sha256', $rawRefreshToken);

    // Revoke any old refresh tokens for this user (single session)
    RefreshToken::where('user_id', $user->id)->delete();

    RefreshToken::create([
        'user_id'    => $user->id,
        'token_hash' => $hashedToken,
        'expires_at' => now()->addDays(7),
    ]);

    return [
        'status'        => true,
        'code'          => 200,
        'access_token'  => $accessToken,
        'refresh_token' => $rawRefreshToken, // sent to client once
        'user'          => $user,
    ];
}

    public function createUser(array $data): array
    {
        $user = User::create([
            'first_name'         => $data['first_name'],
            'last_name'          => $data['last_name'],
            'username'           => $data['username'],
            'email'              => $data['email'],
            'phone'              => $data['phone'],
            'role'               => $data['role'],
            'password'           => Hash::make(self::DEFAULT_PASSWORD),
            'two_factor_enabled' => true,
        ]);

        return ['status' => true, 'user' => $user];
    }

    public function generateNewTokenPair(User $user): array
{
    return $this->generateToken($user);
}
}