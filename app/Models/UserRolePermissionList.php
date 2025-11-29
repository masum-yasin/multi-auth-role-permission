<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // ← Change this line
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class UserRolePermissionList extends Authenticatable // ← Change this line
{
    use HasFactory, HasRoles, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'mobile', 'photo', 'user_id', 'role'
    ];

    protected $hidden = [
        'password',
    ];

    // protected $guard_name = 'permission'; // ← Change guard to 'permission'
    protected $guard_name = 'web';


    public function vendor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}