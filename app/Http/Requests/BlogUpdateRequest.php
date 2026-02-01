<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BlogUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('blog')->id ?? null; // route model binding

        return [
            'title'             => 'required|string|max:191',
            'slug'              => 'required|string|max:191|unique:blogs,slug,'.$id,
            'short_description' => 'nullable|string|max:500',
            'long_description'  => 'nullable|string',
            'feature_image'     => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'publish_date'      => 'nullable|date',
            'is_active'         => 'required|boolean',
        ];
    }
}
