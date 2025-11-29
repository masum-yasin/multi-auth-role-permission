<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\UserRolePermissionList;

class PermissionHelper
{
    // Method to check if the user has a specific permission
    public static function has($permissionName)
    {
        $user = Auth::user();
        if (!$user) return false;

        // 1. Permission user (user_role_permission_lists table)
        if ($user instanceof \App\Models\UserRolePermissionList) {
            return $user->can($permissionName);
        }

        // 2. Super admin (full access)
        if ($user instanceof \App\Models\User && $user->is_admin == 1) {
            return true;
        }

        // 3. Vendor admin (checks vendor menu permissions)
        if ($user instanceof \App\Models\User && $user->is_admin == 2) {
            return $user->hasMenuPermission($permissionName);
        }

        return false;
    }
}
