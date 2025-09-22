<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'category_id';
    protected $keyType = 'int'; // نوع المفتاح
    protected $fillable = ['category_name'];



    public function reports()
    {
        return $this->hasMany(Report::class, 'category_id', 'category_id');
    }

    public function sectors()
    {
        return $this->hasMany(Sector::class, 'category_id', 'category_id');
    }
}
