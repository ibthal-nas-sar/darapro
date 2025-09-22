<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Facility;
use App\Models\Subcategory;

class Sector extends Model
{
    protected $table = 'sectors';
    protected $primaryKey = 'sector_id';
    public $incrementing = true;
    protected $fillable = ['sector_name', 'category_id', 'id_subcategory', 'description_sec'];

    // علاقة مع facilities بناءً على id_subcategory
    public function facilities()
    {
        return $this->hasMany(Facility::class, 'id_subcategory', 'id_subcategory');
    }

    // علاقة مع subcategory
    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class, 'id_subcategory', 'id_subcategory');
    }
}
