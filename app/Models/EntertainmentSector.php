<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EntertainmentSector extends Model
{
    protected $table = 'entertainment_sector';
      public $timestamps = false;
    protected $primaryKey = 'id_entertainment';
    protected $fillable = [
        'facility_name',
        'facility_type',
        'damage_type',
        'governorate',
        'geo_location',
        'description_entertainment',
        'status_entertainment',
        'id_subcategory',
        'damage_report_id',
    ];

    public function damageReport()
    {
        return $this->belongsTo(DamageReport::class, 'damage_report_id');
    }
}
