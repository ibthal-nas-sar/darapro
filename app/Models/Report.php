<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $table = 'damage_reports';
    protected $primaryKey = 'report_id';
    public $incrementing = false;
    protected $keyType = 'string';

   protected $fillable = [
        'user_id', 'category_id', 'sector_id', 'cemetery_name', 'cemetery_governorate', 'cemetery_location_details', 'created_at', 'updated_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }



    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }

    public function media()
    {
        return $this->hasMany(DamageMedia::class, 'report_id', 'report_id');
    }

    public function request()
    {
        return $this->hasOne(Request::class, 'report_id', 'report_id');
    }
}
