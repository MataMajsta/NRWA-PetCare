<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegistrationRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'ime' => ['required', 'string'],
            'uloga' => ['required', 'string', 'unique:users'],
            'email' => ['required', 'email:filter'],
            'password' => ['required', 'string', 'min:6', 'confirmed']
        ];
    }
}
