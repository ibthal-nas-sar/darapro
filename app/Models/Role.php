<?php

   namespace App\Models;

   use Illuminate\Database\Eloquent\Model;

   class Role extends Model
   {

       protected $table = 'roles'; // تحديد اسم الجدول صراحةً
       protected $primaryKey = 'role_id'; // تحديد المفتاح الأساسي كـ role_id بدلاً من id
       public $incrementing = true; // لأن role_id هو مفتاح تلقائي
       protected $keyType = 'int'; // نوع المفتاح الأساسي (عدد صحيح)
       protected $fillable = ['role_name']; // الحقول القابلة للتعبئة

       public function users()
       {
           return $this->hasMany(User::class, 'role_id', 'role_id');
       }
   }
