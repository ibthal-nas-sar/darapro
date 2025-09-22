<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationalFacilities extends Model
{
    protected $table = 'educational_facilities';
    protected $primaryKey = 'id_Educational';
     public $timestamps = false;
    protected $fillable = [
        'Educational_name',
        'address',
        'damage_status',
        'additional_details',
        'id_subcategory',
        'damage_report_id',
    ];

    public function damageReport()
    {
        return $this->belongsTo(DamageReport::class, 'damage_report_id');
    }
}
