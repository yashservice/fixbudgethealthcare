<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AgentStoreRequest extends FormRequest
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
            'name' => 'required|string|max:100',
            'father_name' => 'required|string|max:100',
            'mobile_number' => 'required|string|max:30',
            'email' => 'required|email|unique:users,email|max:100',
            'password' => 'required|string|min:6|confirmed|max:100',
            'address' => 'required|string|max:191',
            'city' => 'required|string|max:50',
            'state' => 'required|string|max:50',
            'zip_code' => 'required|string|max:15',
            'country' => 'required|string|max:50'
        ];
    }
}
