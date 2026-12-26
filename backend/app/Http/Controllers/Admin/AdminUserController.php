<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminUserIndexRequest;
use App\Http\Requests\Admin\UpdateUserRoleRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdminUserController extends Controller
{
    public function index(AdminUserIndexRequest $request): AnonymousResourceCollection
    {
        $filters = $request->validated();
        $query = User::query();

        if (filled($filters['search'] ?? null)) {
            $search = $filters['search'];
            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if (filled($filters['role'] ?? null)) {
            $query->where('role', $filters['role']);
        }

        $query->orderBy(
            $filters['sort_by'] ?? 'created_at',
            $filters['sort_direction'] ?? 'desc',
        );

        return UserResource::collection(
            $query->paginate($request->integer('per_page', 15))->withQueryString(),
        );
    }

    public function updateRole(UpdateUserRoleRequest $request, User $user): UserResource
    {
        $newRole = $request->validated('role');

        $user = DB::transaction(function () use ($user, $newRole): User {
            $admins = User::query()
                ->where('role', User::ROLE_ADMIN)
                ->lockForUpdate()
                ->get(['id']);
            $user = User::query()->lockForUpdate()->findOrFail($user->getKey());

            if ($user->isAdmin() && $newRole === User::ROLE_USER) {
                if ($admins->count() <= 1) {
                    throw ValidationException::withMessages([
                        'role' => ['Le dernier administrateur ne peut pas être rétrogradé.'],
                    ]);
                }
            }

            $user->role = $newRole;
            $user->save();

            return $user;
        });

        return new UserResource($user->refresh());
    }
}
