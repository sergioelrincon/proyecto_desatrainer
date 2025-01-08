<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GroupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'active' => 'boolean',
            'users' => 'array',
            'users.*' => 'exists:users,id',
            'scenarios' => 'array',
            'scenarios.*' => 'exists:scenarios,id',
        ];
    }
}