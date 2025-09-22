<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subcategory extends Model
{
    protected $table = 'subcategory';
    protected $primaryKey = 'id_subcategory';
    public $timestamps = false;

    public function sector()
    {
        return $this->belongsTo(Sector::class, 'sector_id');
    }
}
