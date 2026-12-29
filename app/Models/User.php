<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    protected $fillable = ['name', 'username', 'password'];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = ['password' => 'hashed', 'is_active' => 'boolean'];

    public function isAdmin(): bool
    {
        return in_array(DB::table('roles')->where('id', $this->role_id)->value('name'), ['Super Admin', 'Admin'], true);
    }
}