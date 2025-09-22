<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DamageReport extends Model
{
    protected $table = 'damage_reports';
    protected $primaryKey = 'report_id';
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [
        'full_name',
        'id_number',
        'phone_number',
        'address',
        'category_id',
        'sector_id',
        'user_id',
        'damage_date',
        'severity',
        'damage_type_id',
        'estimated_cost',
        'description_r',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function cemetery()
    {
        return $this->hasOne(Cemetery::class, 'damage_report_id');
    }

    public function damagedHouses()
    {
        return $this->hasOne(DamagedHouses::class, 'damage_report_id');
    }

    public function educationalFacilities()
    {
        return $this->hasOne(EducationalFacilities::class, 'damage_report_id');
    }
    public function sector()
{
    return $this->belongsTo(Sector::class, 'sector_id');
}
    public function entertainmentSector()
    {
        return $this->hasOne(EntertainmentSector::class, 'damage_report_id');
    }

    public function facilities()
    {
        return $this->hasOne(Facilities::class, 'damage_report_id');
    }

    public function healthFacilities()
    {
        return $this->hasOne(HealthFacilities::class, 'damage_report_id');
    }

    public function industrialFacilities()
    {
        return $this->hasOne(IndustrialFacilities::class, 'damage_report_id');
    }

    public function martyrs()
    {
        return $this->hasOne(Martyrs::class, 'damage_report_id');
    }

    public function displacedPersons()
    {
        return $this->hasOne(DisplacedPersons::class, 'damage_report_id');
    }

    public function missingPersons()
    {
        return $this->hasOne(MissingPersons::class, 'damage_report_id');
    }

    public function mosques()
    {
        return $this->hasOne(Mosques::class, 'damage_report_id');
    }

    public function churches()
    {
        return $this->hasOne(Churches::class, 'damage_report_id');
    }

    // إضافة علاقة جديدة مع damage_requests
    public function requests()
    {
        return $this->hasMany(DamageRequest::class, 'report_id');
    }
    public function damageType()
{
    return $this->belongsTo(DamageType::class, 'damage_type_id');
}

}
