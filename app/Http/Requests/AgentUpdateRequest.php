<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class AgentUpdateRequest extends FormRequest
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
        $agent = $this->agent; // get from route parameter
        $user_id = 0;
        $user = DB::table('users')->where('agent_id', $agent->id)->first();
        if ($user) {
            $user_id = $user->id;
        }

        return [
            'name' => 'required|string|max:100',
            'father_name' => 'required|string|max:100',
            'mobile_number' => 'required|string|max:30',
            'email' => [
                'required',
                'email',
                // Unique in 'users' table, excluding current user
                Rule::unique('users')->ignore($user_id)
            ],
            'address' => 'required|string|max:191',
            'city' => 'required|string|max:50',
            'state' => 'required|string|max:50',
            'zip_code' => 'required|string|max:15',
            'country' => 'required|string|max:50'
        ];
    }
}
