<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\Paginator;

class UserService
{
    /**
     * Get all users with optional filtering
     */
    public function getAllUsers(?string $role = null, bool $active = true, int $perPage = 15)
    {
        $query = User::query();

        if ($role) {
            $query->where('role', $role);
        }

        if ($active) {
            $query->where('is_active', true);
        }

        return $query->paginate($perPage);
    }

    /**
     * Create a new user
     */
    public function createUser(array $data): User
    {
        return User::create($data);
    }

    /**
     * Update user
     */
    public function updateUser(User $user, array $data): User
    {
        $user->update($data);
        return $user;
    }

    /**
     * Delete user (soft delete)
     */
    public function deleteUser(User $user): bool
    {
        return $user->delete();
    }

    /**
     * Get user by email
     */
    public function getUserByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    /**
     * Get users by role
     */
    public function getUsersByRole(string $role): Collection
    {
        return User::where('role', $role)->where('is_active', true)->get();
    }

    /**
     * Toggle user active status
     */
    public function toggleActiveStatus(User $user): User
    {
        $user->is_active = !$user->is_active;
        $user->save();
        return $user;
    }

    /**
     * Update last login timestamp
     */
    public function updateLastLogin(User $user): User
    {
        $user->last_login_at = now();
        $user->save();
        return $user;
    }

    /**
     * Get vendor employees
     */
    public function getVendorEmployees(int $vendorId)
    {
        return User::where('vendor_id', $vendorId)
            ->where('role', 'employee')
            ->where('is_active', true)
            ->get();
    }
}
