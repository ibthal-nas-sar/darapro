<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cemetery extends Model
{
    protected $table = 'cemetery';
     public $timestamps = false;
    protected $primaryKey = 'id_cemetery';
    protected $fillable = [
        'cemetery_name',
        'governorate',
        'location_details',
        'category_id',
        'damage_status',
        'damage_report_id',
    ];

    public function damageReport()
    {
        return $this->belongsTo(DamageReport::class, 'damage_report_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
