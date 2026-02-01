<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientBooking extends Model
{
    use HasFactory;

    protected $fillable = ['serial_number', 'patient_name', 'mobile_number', 'contact_person_name', 'contact_person_mobile_number', 'hospital_id', 'doctor_id', 'appointment_fees', 'agent_id', 'appointment_datetime', 'address', 'city', 'state_id', 'pin_code', 'country_id', 'created_user_id', 'created_user_ip', 'created_at', 'updated_user_id', 'updated_user_ip', 'updated_at', 'deleted_user_id', 'deleted_user_ip', 'deleted_at', 'is_deleted','stage_status'];

    // In User.php model
    public function setSerialNumber($value)
    {
        $this->attributes['serial_number'] = 'PA' . str_pad($value, 10, '0', STR_PAD_LEFT);
    }
}
