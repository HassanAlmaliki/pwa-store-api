<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

/**
 * @group المصادقة (Authentication)
 *
 * نقاط نهاية إدارة المصادقة، تسجيل المستخدمين والمطورين، تسجيل الدخول، واسترجاع بيانات الملف الشخصي ورموز الوصول.
 */
class AuthController extends Controller
{
    /**
     * Register a new user with user or developer role.
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $role = $validated['role'];
        unset($validated['role']);

        $user = new User($validated);
        $user->is_active = true;
        $user->is_verified = false;
        $user->save();
        $user->assignRole($role);

        $token = $user->createToken('auth_token')->plainTextToken;

        return $this->successResponse([
            'user' => new UserResource($user->load(['roles', 'permissions'])),
            'token' => $token,
            'token_type' => 'Bearer',
        ], __('messages.registered_successfully'), Response::HTTP_CREATED);
    }

    /**
     * Authenticate user by email or username.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $login = $request->validated('login');
        $password = $request->validated('password');

        $user = User::where('email', $login)
            ->orWhere('username', $login)
            ->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            return $this->errorResponse(
                __('messages.invalid_credentials'),
                Response::HTTP_UNAUTHORIZED
            );
        }

        if (! $user->is_active) {
            return $this->errorResponse(
                __('messages.account_inactive'),
                Response::HTTP_FORBIDDEN
            );
        }

        $user->forceFill(['last_login_at' => now()])->save();

        $token = $user->createToken('auth_token')->plainTextToken;

        return $this->successResponse([
            'user' => new UserResource($user->load(['roles', 'permissions'])),
            'token' => $token,
            'token_type' => 'Bearer',
        ], __('messages.logged_in_successfully'));
    }

    /**
     * Return authenticated user profile.
     */
    public function me(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return $this->successResponse(
            new UserResource($user->load(['roles', 'permissions']))
        );
    }

    /**
     * Revoke the current access token.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return $this->successResponse(
            null,
            __('messages.logged_out_successfully')
        );
    }
}
