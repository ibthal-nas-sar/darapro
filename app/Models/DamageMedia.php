<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DamageMedia extends Model
{

    protected $table = 'damage_media';
    protected $primaryKey = 'media_id';
    protected $fillable = ['report_id', 'file_path', 'file_type', 'uploaded_at'];
    public $timestamps = false;
    public function report()
    {
        return $this->belongsTo(Report::class, 'report_id', 'report_id');
    }
}
