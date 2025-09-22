<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndustrialFacilities extends Model
{ public $timestamps = false;
    protected $table = 'industrial_facilities';
    protected $primaryKey = 'id_industrial';
    protected $fillable = [
        'facility_name',
        'industrial_sector',
        'governorate',
        'type_of_damage',
        'id_subcategory',
        'damage_report_id',
    ];

    public function damageReport()
    {
        return $this->belongsTo(DamageReport::class, 'damage_report_id');
    }
}
