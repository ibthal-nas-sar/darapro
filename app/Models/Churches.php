<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Churches extends Model
{
    protected $table = 'churches';
    protected $primaryKey = 'id_churches';
     public $timestamps = false;

    protected $fillable = [
        'church_name',
        'governorate',
        'address',
        'status_ch',
        'description_ch',
        'notes',
        'id_subcategory',
        'damage_report_id',
    ];

    public function damageReport()
    {
        return $this->belongsTo(DamageReport::class, 'damage_report_id');
    }
}
