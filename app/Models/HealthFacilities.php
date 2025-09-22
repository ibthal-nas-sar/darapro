<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HealthFacilities extends Model
{
    protected $table = 'health_facilities';
     public $timestamps = false;
    protected $primaryKey = 'id_health';
    protected $fillable = [
        'health_facility_name',
        'health_facility_type',
        'address',
        'status_health',
        'id_subcategory',
        'damage_report_id',
    ];

    public function damageReport()
    {
        return $this->belongsTo(DamageReport::class, 'damage_report_id');
    }
}
