<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DamageType extends Model
{
    protected $table = 'damage_types';
    protected $primaryKey = 'damage_type_id';
     public $timestamps = false;
    protected $fillable = ['damage_type_name', 'description_d'];

    public function reports()
    {
        return $this->hasMany(Report::class, 'damage_type_id', 'damage_type_id');
    }
    public function report()
{
    return $this->belongsTo(DamageReport::class, 'report_id');
}
}
