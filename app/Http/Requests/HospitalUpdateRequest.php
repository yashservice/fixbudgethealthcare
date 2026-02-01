<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class HospitalUpdateRequest extends FormRequest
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
        $hospital = $this->hospital; // get from route parameter

        $user_id = 0;
        $user = DB::table('users')->where('hospital_id', $hospital->id)->first();
        if ($user) {
            $user_id = $user->id;
        }

        return [
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $user_id,
            'mobile_number' => 'required',
            'registration_number' => 'required',
            'contact_person' => 'required',
            'contact_person_number' => 'required',
            'address' => 'required',
            'city' => 'required',
            'state' => 'required',
            'pin_code' => 'required',
            'country' => 'required',
            'hospital_logo' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048'
        ];
    }
}
