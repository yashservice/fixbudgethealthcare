<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PatientBookingUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array|string>
     */
    public function rules(): array
    {
        return [
            'patient_name' => 'required',
            'mobile_number' => 'required',
            'contact_person_name' => 'required',
            'contact_person_mobile_number' => 'required',
            'hospital_id' => 'required',
            'doctor_id' => 'required',
            'appointment_fees' => 'required',
            'appointment_datetime' => 'required',
            'address' => 'required',
            'city' => 'required',
            'state_id' => 'required',
            'pin_code' => 'required',
            'country_id' => 'required'
        ];
    }
}
