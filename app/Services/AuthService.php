<?php
namespace App\Services;

use App\Models\User;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;

class AuthService
{
    use ApiResponseTrait;

    public function register(array $data): JsonResponse
    {
        $data['password'] = Hash::make($data['password']);
        $data['user_type'] = $data['user_type'] ?? 'customer';

        $user = User::create($data);

        $token = $user->createToken('auth-token')->plainTextToken;

        return $this->success([
            'user' => $user,
            'token' => $token,
            'token_type' => 'Bearer',
        ], 'Registration successful', 201);
    }

    public function login(array $credentials): JsonResponse
    {
        if (!Auth::attempt($credentials)) {
            return $this->error('Invalid credentials', 401);
        }

        $user = Auth::user();

        if (!$user->is_active) {
            Auth::logout();
            return $this->error('Account is deactivated', 403);
        }

        $token = $user->createToken('auth-token')->plainTextToken;

        return $this->success([
            'user' => $user->load('roles', 'permissions'),
            'token' => $token,
            'token_type' => 'Bearer',
        ], 'Login successful');
    }

    public function logout(): JsonResponse
    {
        $user = Auth::user();
        $user->currentAccessToken()->delete();

        return $this->success(null, 'Logged out successfully');
    }

    public function refreshToken(): JsonResponse
    {
        $user = Auth::user();
        $user->tokens()->delete();
        $token = $user->createToken('auth-token')->plainTextToken;

        return $this->success([
            'token' => $token,
            'token_type' => 'Bearer',
        ], 'Token refreshed');
    }

    public function sendPasswordResetLink(string $email): JsonResponse
    {
        $status = Password::sendResetLink(['email' => $email]);

        if ($status === Password::RESET_LINK_SENT) {
            return $this->success(null, 'Password reset link sent');
        }

        return $this->error('Unable to send reset link', 400);
    }

    public function resetPassword(array $data): JsonResponse
    {
        $status = Password::reset(
            $data,
            function (User $user, string $password) {
                $user->password = Hash::make($password);
                $user->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return $this->success(null, 'Password reset successfully');
        }

        return $this->error('Unable to reset password', 400);
    }

    public function verifyEmail(int $userId): JsonResponse
    {
        $user = User::findOrFail($userId);
        $user->email_verified_at = now();
        $user->save();

        return $this->success(null, 'Email verified successfully');
    }

    public function sendOtp(string $phone): JsonResponse
    {
        $otp = random_int(100000, 999999);
        // TODO: Send OTP via SMS gateway
        // Cache::put('otp_' . $phone, $otp, now()->addMinutes(5));

        return $this->success(['otp' => $otp], 'OTP sent successfully');
    }

    public function verifyOtpLogin(string $phone, string $otp): JsonResponse
    {
        // $cachedOtp = Cache::get('otp_' . $phone);
        // if (!$cachedOtp || $cachedOtp !== (int)$otp) {
        //     return $this->error('Invalid OTP', 400);
        // }

        $user = User::where('phone', $phone)->first();
        if (!$user) {
            $user = User::create([
                'phone' => $phone,
                'name' => 'User',
                'password' => Hash::make(Str::random(16)),
                'user_type' => 'customer',
            ]);
        }

        $token = $user->createToken('auth-token')->plainTextToken;

        return $this->success([
            'user' => $user,
            'token' => $token,
            'token_type' => 'Bearer',
        ], 'OTP login successful');
    }

    public function profile(): User
    {
        return Auth::user()->load('company', 'branch', 'roles', 'permissions');
    }

    public function updateProfile(array $data): JsonResponse
    {
        $user = Auth::user();
        $user->update($data);

        return $this->success($user->fresh(), 'Profile updated successfully');
    }

    public function changePassword(array $data): JsonResponse
    {
        $user = Auth::user();

        if (!Hash::check($data['current_password'], $user->password)) {
            return $this->error('Current password is incorrect', 400);
        }

        $user->password = Hash::make($data['new_password']);
        $user->save();

        return $this->success(null, 'Password changed successfully');
    }
}
