<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Hospital;
use App\Models\Department;
use App\Models\Designation;


class Doctor extends Model
{
    use HasFactory;

    protected $fillable = [
        'hospital_id',
        'department_id',
        'designation_id',
        'name',
        'mobile_number',
        'specialty',
        'appointment_fees',
        'created_user_id',
        'created_user_ip',
        'created_at',
        'updated_user_id',
        'updated_user_ip',
        'updated_at',
        'banned_user_id',
        'banned_user_ip',
        'banned_at',
        'deleted_user_id',
        'deleted_user_ip',
        'deleted_at',
        'is_deleted'
    ];

    // One-to-One (belongsTo) relationships
    public function hospital()
    {
        return $this->belongsTo(Hospital::class, 'hospital_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function designation()
    {
        return $this->belongsTo(Designation::class, 'designation_id');
    }
}
