<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class PasswordResetAttempt extends Model
{
     protected $fillable = [
        'phone_number',
        'action',
        'ip_address',
        'user_agent'
    ];

}
