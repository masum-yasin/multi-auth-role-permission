<?php

namespace App\Auth;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\UserProvider;
use App\Models\User;
use App\Models\UserRolePermissionList;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;



class HybridUserProvider implements UserProvider
{
    public function retrieveById($identifier)
    {
        // Try main users table first (superadmin / vendor)
        $user = User::find($identifier);
        if ($user) return $user;

        // Then try permission users table (employee / accountant / operator)
        return UserRolePermissionList::find($identifier);
    }

    public function retrieveByToken($identifier, $token)
    {
        // Not using remember_token
        return null;
    }

    public function updateRememberToken(Authenticatable $user, $token)
    {
        // Not needed for now
    }

    public function retrieveByCredentials(array $credentials)
    {
        if (empty($credentials['email'])) {
            return null;
        }

        $email = $credentials['email'];

        // 1) Check users table
        $user = User::where('email', $email)->first();
        if ($user) return $user;

        // 2) Check user_role_permission_lists table
        return UserRolePermissionList::where('email', $email)->first();
    }

    public function validateCredentials(Authenticatable $user, array $credentials)
    {
        $plain = $credentials['password'] ?? '';
        return Hash::check($plain, $user->password);
    }
}
