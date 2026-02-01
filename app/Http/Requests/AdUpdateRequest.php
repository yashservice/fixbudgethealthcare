<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ad_name'     => 'required|string|max:150',
            'client_name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'start_date'  => 'required|date',
            'expire_date' => 'required|date|after_or_equal:start_date',
            'photo'       => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active'   => 'required|boolean',
        ];
    }
}
