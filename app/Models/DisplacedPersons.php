<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DisplacedPersons extends Model
{
    protected $table = 'displacedpersons';
     public $timestamps = false;
    protected $fillable = [
        'head_id_number',
        'head_name',
        'relation_to_head',
        'individual_id_number',
        'individual_name',
        'birth_date',
        'age',
        'phone_number',
        'gender',
        'presence_status',
        'displaced_from',
        'id_humanitariansector',
        'damage_report_id',
    ];

    public function damageReport()
    {
        return $this->belongsTo(DamageReport::class, 'damage_report_id');
    }
}
