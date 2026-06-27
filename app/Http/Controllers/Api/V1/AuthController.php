<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(private AuthService $authService) {}

    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:20|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'user_type' => 'nullable|string|in:customer,agent',
        ]);

        return $this->authService->register($validated);
    }

    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required_without:phone|string|email',
            'phone' => 'required_without:email|string',
            'password' => 'required|string',
        ]);

        $credentials = [];
        if (isset($validated['email'])) {
            $credentials['email'] = $validated['email'];
        } else {
            $credentials['phone'] = $validated['phone'];
        }
        $credentials['password'] = $validated['password'];

        return $this->authService->login($credentials);
    }

    public function logout(): JsonResponse
    {
        return $this->authService->logout();
    }

    public function refresh(): JsonResponse
    {
        return $this->authService->refreshToken();
    }

    public function profile(): JsonResponse
    {
        $user = $this->authService->profile();
        return response()->json(['success' => true, 'data' => $user]);
    }

    public function updateProfile(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|string|email|max:255|unique:users,email,' . auth()->id(),
            'phone' => 'sometimes|string|max:20|unique:users,phone,' . auth()->id(),
            'avatar' => 'nullable|string',
        ]);

        return $this->authService->updateProfile($validated);
    }

    public function changePassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        return $this->authService->changePassword($validated);
    }

    public function forgotPassword(Request $request): JsonResponse
    {
        $validated = $request->validate(['email' => 'required|email']);
        return $this->authService->sendPasswordResetLink($validated['email']);
    }

    public function resetPassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'token' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        return $this->authService->resetPassword($validated);
    }

    public function verifyEmail(int $id): JsonResponse
    {
        return $this->authService->verifyEmail($id);
    }

    public function sendOtp(Request $request): JsonResponse
    {
        $validated = $request->validate(['phone' => 'required|string']);
        return $this->authService->sendOtp($validated['phone']);
    }

    public function verifyOtpLogin(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'phone' => 'required|string',
            'otp' => 'required|string|size:6',
        ]);
        return $this->authService->verifyOtpLogin($validated['phone'], $validated['otp']);
    }
}
