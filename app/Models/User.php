<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;


class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable,  HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'firstName',
        'lastName',
        'email',
        'mobile',
        'password',
        'is_admin',
        'photo',
        'otp',
    ];
protected $attributes = [
    'otp' => '0'
];
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];


    public static function getpermissionGroups(){

        $permission_groups = DB::table('permissions')->select('group_name')->groupBy('group_name')->get();
        return $permission_groups;

    }

    public static function getPermissionByGroupName($group_name){

        $permission_groups = DB::table('permissions')->select('id', 'name')->where('group_name', $group_name)->get();
        return $permission_groups;


    }

    public static function roleHasPermissions($role, $permissions)
{
    foreach ($permissions as $permission) {
        if (!$role->hasPermissionTo($permission->name)) {
            return false;
        }
    }
    return true;
}



// Add this method to check vendor menu permissions
public function hasMenuPermission($permissionName)
{
    // Super admin has all permissions
    if ($this->is_admin == 1) {
        return true;
    }
    
    // Vendor admin - check vendor_menu_permissions table
    if ($this->is_admin == 2) {
        return VendorMenuPermission::where('user_id', $this->id)
            ->whereHas('permission', function($query) use ($permissionName) {
                $query->where('name', $permissionName);
            })
            ->exists();
    }
    
    return false;
}

// Add this relationship
public function vendorMenuPermissions()
{
    return $this->hasMany(VendorMenuPermission::class, 'user_id');
}

}
