<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mosques extends Model
{
    protected $table = 'mosques';
    protected $primaryKey = 'id_mosques';
     public $timestamps = false;
    protected $fillable = [
        'mosque_name',
        'governorate',
        'address',
        'status',
        'area',
        'number_of_floors',
        'estimated_cost',
        'id_subcategory',
        'damage_report_id',
    ];

    public function damageReport()
    {
        return $this->belongsTo(DamageReport::class, 'damage_report_id');
    }
}
