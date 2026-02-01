<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PackageUpdateRequest extends FormRequest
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
            'department_id' => 'required',
            'name' => 'required',
            'description' => 'required',
            'rate' => 'required|numeric',
            'commission_type' => 'required',
            'commission_value' => 'required|numeric'
        ];
    }
}
