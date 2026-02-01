<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HospitalStoreRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'registration_number' => 'required',
            'mobile_number' => 'required',
            'email' => 'required|email|unique:users,email',
            'contact_person' => 'required',
            'contact_person_number' => 'required',
            'password' => 'required|string|min:6|confirmed',
            'address' => 'required',
            'city' => 'required',
            'state' => 'required',
            'pin_code' => 'required',
            'country' => 'required',
            'type' => 'required',
            'hospital_logo' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048'
        ];
    }
}
