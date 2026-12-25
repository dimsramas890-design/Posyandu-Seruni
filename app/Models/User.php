<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'users';

    protected $primaryKey = 'id_user';

    protected $fillable = [
        'nama_user',
        'email_user',
        'password',
        'alamat_user',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function getRememberTokenName(): ?string
    {
        return null;
    }

    public function userRoles(): HasMany
    {
        return $this->hasMany(UserRole::class, 'id_user', 'id_user');
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_roles', 'id_user', 'id_role');
    }

    public function primaryRoleName(): ?string
    {
        return $this->roles()->value('nama_role');
    }
}
