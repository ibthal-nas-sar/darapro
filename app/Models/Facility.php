<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Sector;

class Facility extends Model
{
    protected $table = 'facilities';
    protected $primaryKey = 'id_Facilities';
    public $incrementing = true;
     public $timestamps = false;
    protected $fillable = ['Facilities_name', 'sector_id', 'governorate', 'type_Facilities', 'damage_status'];

    public function sector()
    {
        return $this->belongsTo(Sector::class, 'sector_id', 'sector_id');
    }
     public function damageReport()
    {
        return $this->belongsTo(DamageReport::class, 'damage_report_id');
    }
}
