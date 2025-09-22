<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DamagedHouses extends Model
{
    protected $table = 'damagedhouses'; // تعديل هنا ليطابق الجدول الفعلي
    protected $primaryKey = 'id_DamagedHouses';
     public $timestamps = false;
    protected $fillable = [
        'person_name',
        'ID_number',
        'phone_number',
        'governorate',
        'damage_status',
        'id_subcategory',
        'damage_report_id',
    ];

    public function damageReport()
    {
        return $this->belongsTo(DamageReport::class, 'damage_report_id');
    }
}
