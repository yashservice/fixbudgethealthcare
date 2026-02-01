<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Doctor;
use App\Models\Department;
use App\Models\Designation;

class Hospital extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'registration_number', 'email', 'mobile_number', 'contact_person', 'contact_person_number', 'address', 'city', 'state', 'pin_code', 'country', 'description', 'logo', 'review_rating', 'created_user_id', 'created_user_ip', 'created_at', 'updated_user_id', 'updated_user_ip', 'updated_at', 'banned_user_id', 'banned_user_ip', 'banned_at', 'deleted_user_id', 'deleted_user_ip', 'deleted_at', 'is_deleted','type'];

    public function doctors()
    {
        return $this->hasMany(Doctor::class, 'hospital_id', 'id');
    }
}
