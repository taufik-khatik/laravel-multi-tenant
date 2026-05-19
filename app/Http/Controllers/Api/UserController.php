<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    /**
     * GET /api/users
     * Returns ONLY users belonging to the current tenant.
     * The TenantScope handles the WHERE clause automatically.
     */
    public function index(): JsonResponse
    {
        // This query auto-becomes:
        // SELECT * FROM users WHERE tenant_id = {current_tenant_id}
        $users = User::with('orders')->get();

        return response()->json([
            'tenant' => app('tenant')->name,
            'users'  => $users,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8',
        ]);

        // tenant_id is auto-filled by BelongsToTenant trait's creating() hook
        $user = User::create($data);

        return response()->json($user, 201);
    }

    public function show(int $id): JsonResponse
    {
        // findOrFail also applies TenantScope — can't fetch another tenant's user!
        $user = User::findOrFail($id);

        return response()->json($user);
    }
}
