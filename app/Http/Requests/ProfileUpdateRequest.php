<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Require a valid name string up to 255 characters.
            'name' => ['required', 'string', 'max:255'],
            // Require a unique, lowercase, valid email address for the user.
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                // Ignore the current user's ID to allow saving the same email address.
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
        ];
    }
}
