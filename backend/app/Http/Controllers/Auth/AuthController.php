<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\UpdateProfileRequest;
use App\Http\Resources\AuthSessionResource;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{
    public function register(RegisterRequest $request): JsonResponse
    {
        $attributes = $request->validated();
        [$user, $token] = DB::transaction(function () use ($attributes): array {
            $user = new User($attributes);
            $user->role = User::ROLE_USER;
            $user->save();

            return [$user, $user->createToken('codex-api')->plainTextToken];
        });

        return (new AuthSessionResource([
            'token' => $token,
            'user' => $user,
        ]))->response()->setStatusCode(Response::HTTP_CREATED);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->validated();
        $user = User::query()->where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'message' => 'Les identifiants fournis sont invalides.',
            ], Response::HTTP_UNAUTHORIZED);
        }

        $token = $user->createToken('codex-api')->plainTextToken;

        return (new AuthSessionResource([
            'token' => $token,
            'user' => $user,
        ]))->response();
    }

    public function logout(Request $request): \Illuminate\Http\Response
    {
        $token = $request->user()->currentAccessToken();

        if ($token instanceof PersonalAccessToken) {
            $token->delete();
        }

        return response()->noContent();
    }

    public function profile(Request $request): UserResource
    {
        return new UserResource($request->user());
    }

    public function updateProfile(UpdateProfileRequest $request): UserResource
    {
        $user = $request->user();
        $user->fill($request->validated())->save();

        return new UserResource($user->refresh());
    }
}
