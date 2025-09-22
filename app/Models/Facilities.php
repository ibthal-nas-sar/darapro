<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facilities extends Model
{
    protected $table = 'facilities';
     public $timestamps = false;

    protected $primaryKey = 'id_Facilities';
    protected $fillable = [
        'Facilities_name',
        'governorate',
        'type_Facilities',
        'damage_status',
        'id_subcategory',
        'damage_report_id',
    ];

    public function damageReport()
    {
        return $this->belongsTo(DamageReport::class, 'damage_report_id');
    }
}
