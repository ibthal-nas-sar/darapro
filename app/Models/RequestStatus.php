<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequestStatus extends Model
{
    protected $table = 'request_status';
    protected $primaryKey = 'status_id';

    protected $fillable = ['status_name'];

    public function requests()
    {
        return $this->hasMany(DamageRequest::class, 'status_id', 'status_id');
    }
}
