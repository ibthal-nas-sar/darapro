<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MissingPersons extends Model
{
    protected $table = 'missingpersons';
     public $timestamps = false;
    protected $fillable = [
        'MissingPersons_name',
        'place_of_loss',
        'age',
        'date_of_loss',
        'id_humanitariansector',
        'damage_report_id',
    ];

    public function damageReport()
    {
        return $this->belongsTo(DamageReport::class, 'damage_report_id');
    }
}
