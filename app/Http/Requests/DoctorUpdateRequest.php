<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DoctorUpdateRequest extends FormRequest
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
            'hospital_id' => 'required',
            'department_id' => 'required',
            'designation_id' => 'required',
            'name' => 'required',
            'mobile_number' => 'required',
            'specialty' => 'required',
            'appointment_fees' => 'required'
        ];
    }
}
