<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Martyrs extends Model
{
    protected $table = 'martyrs';
    protected $primaryKey = 'id_number_martyrs';
    public $incrementing = false;
    public $timestamps = false;
    protected $fillable = [
        'id_number_martyrs',
        'martyrs_name',
        'birth_date',
        'gender',
        'id_humanitariansector',
        'damage_report_id',
    ];
  public function damageReport()
    {
        return $this->belongsTo(DamageReport::class, 'damage_report_id', 'report_id');
    }
}
