<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    protected $fillable = [
        'full_name',
        'id_number',
        'phone_number',
        'family_members',
        'password_hash',
        'role_id',
        'location',
        'reset_token',
        'reset_token_expires_at'
    ];

    protected $hidden = [
        'password_hash',
        'reset_token',
        'reset_token_expires_at'
    ];

    protected $primaryKey = 'user_id';
    public $incrementing = true;
    protected $keyType = 'int';

    /**
     * Get the name of the unique identifier for the user.
     *
     * @return string
     */
    public function getAuthIdentifierName()
    {
        return 'user_id'; // تغيير من id_number إلى user_id
    }

    /**
     * Get the password for the user.
     *
     * @return string
     */
    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    /**
     * Get the role that owns the user.
     */
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id', 'role_id');
    }

    /**
     * Check if the user has any of the given roles.
     *
     * @param array $roles
     * @return bool
     */
    public function hasRole(...$roles)
    {
        return $this->role ? in_array($this->role->role_name, $roles) : false;
    }

    /**
     * Get the user's role name.
     *
     * @return string
     */
    public function getRoleNameAttribute()
    {
        return $this->role->role_name ?? 'غير محدد';
    }
}
