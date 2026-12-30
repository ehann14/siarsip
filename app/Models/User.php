<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    protected $fillable = ['name', 'username', 'password', 'role_id', 'is_active'];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = ['password' => 'hashed', 'is_active' => 'boolean'];

    public function roleName(): ?string
    {
        return DB::table('roles')->where('id', $this->role_id)->value('name');
    }

    public function isSuperAdmin(): bool
    {
        return $this->roleName() === 'Super Admin';
    }

    public function isAdmin(): bool
    {
        return in_array($this->roleName(), ['Super Admin', 'Admin'], true);
    }
}