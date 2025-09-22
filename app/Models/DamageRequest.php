<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DamageRequest extends Model
{
    protected $table = 'damage_requests';
    protected $primaryKey = 'request_id';
    protected $fillable = ['report_id', 'user_id', 'status_id','comments'];

    // علاقة مع المستخدم
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // علاقة مع الحالة
    public function status()
    {
        return $this->belongsTo(RequestStatus::class, 'status_id');
    }

    // علاقة مع التقرير
    public function report()
    {
        return $this->belongsTo(DamageReport::class, 'report_id');
    }
}
