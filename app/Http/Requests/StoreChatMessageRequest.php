<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreChatMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'session_token' => ['nullable', 'string', 'max:64'],
            'message' => ['required', 'string', 'min:1', 'max:1500'],
            'name' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:50'],
            'department' => ['nullable', 'string', 'in:cloud,security,software,consulting,general'],
        ];
    }
}
