<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Request extends Model
{
    protected $table = 'damage_requests';
    protected $primaryKey = 'request_id';
public $timestamps = true;
    protected $fillable = ['report_id', 'user_id', 'status_id', 'comments'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function status()
    {
        return $this->belongsTo(RequestStatus::class, 'status_id', 'status_id');
    }

    public function report()
    {
        return $this->belongsTo(Report::class, 'report_id', 'report_id');
    }
}
