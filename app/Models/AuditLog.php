<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $table = 'audit_log';
    protected $primaryKey = 'log_id';
    protected $fillable = ['user_id', 'action', 'timestamp', 'is_read'];
    protected $dates = ['timestamp'];
    public $timestamps = false;

    /**
     * العلاقة مع نموذج المستخدم
     */
   public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
