<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    /**
     * Get all users
     */
    public function index(Request $request)
    {
        try {
            $this->authorize('viewAny', User::class);

            $users = $this->userService->getAllUsers(
                role: $request->query('role'),
                active: $request->query('active', true) === 'true',
                perPage: $request->query('per_page', 15)
            );

            return response()->json([
                'success' => true,
                'data' => $users,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch users',
                'error' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Get user by ID
     */
    public function show(User $user)
    {
        try {
            $this->authorize('view', $user);

            return response()->json([
                'success' => true,
                'data' => $user->load(['vendor', 'checklists', 'deliveries']),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch user',
                'error' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Create user
     */
    public function store(Request $request)
    {
        try {
            $this->authorize('create', User::class);

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users',
                'password' => 'required|string|min:8',
                'role' => 'required|in:admin,employee,vendor,customer',
                'phone' => 'nullable|string',
                'address' => 'nullable|string',
                'vendor_id' => 'nullable|exists:vendors,id',
            ]);

            $user = $this->userService->createUser($validated);

            return response()->json([
                'success' => true,
                'message' => 'User created successfully',
                'data' => $user,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create user',
                'error' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Update user
     */
    public function update(Request $request, User $user)
    {
        try {
            $this->authorize('update', $user);

            $validated = $request->validate([
                'name' => 'sometimes|string|max:255',
                'email' => 'sometimes|email|unique:users,email,' . $user->id,
                'phone' => 'nullable|string',
                'address' => 'nullable|string',
                'role' => 'sometimes|in:admin,employee,vendor,customer',
                'vendor_id' => 'nullable|exists:vendors,id',
            ]);

            $user = $this->userService->updateUser($user, $validated);

            return response()->json([
                'success' => true,
                'message' => 'User updated successfully',
                'data' => $user,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update user',
                'error' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Delete user
     */
    public function destroy(User $user)
    {
        try {
            $this->authorize('delete', $user);

            $this->userService->deleteUser($user);

            return response()->json([
                'success' => true,
                'message' => 'User deleted successfully',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete user',
                'error' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Toggle user active status
     */
    public function toggleActive(User $user)
    {
        try {
            $this->authorize('update', $user);

            $user = $this->userService->toggleActiveStatus($user);

            return response()->json([
                'success' => true,
                'message' => 'User status updated successfully',
                'data' => $user,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update user status',
                'error' => $e->getMessage(),
            ], 422);
        }
    }
}
