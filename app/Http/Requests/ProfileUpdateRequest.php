<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized
     * to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules for profile updates.
     */
    public function rules(): array
    {
        return [

            // Display Name
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            // Email Address
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)
                    ->ignore($this->user()->id),
            ],

            // Personal Biography
            'bio' => [
                'nullable',
                'string',
                'max:500',
            ],

            // Favorite Book Genre
            'favorite_genre' => [
                'nullable',
                'string',
                'max:100',
            ],

            // Avatar Color
            'avatar_color' => [
                'required',
                'string',
                Rule::in([
                    '#8B7355',
                    '#829B87',
                    '#B77D8B',
                    '#A69BB5',
                    '#D4A85F',
                    '#708A9E',
                    '#3E352D',
                    '#B58B73',
                ]),
            ],
        ];
    }

    /**
     * Get custom validation messages.
     */
    public function messages(): array
    {
        return [

            'name.required' =>
                'Please enter your display name.',

            'name.max' =>
                'Your display name cannot exceed 255 characters.',

            'email.required' =>
                'Please enter your email address.',

            'email.email' =>
                'Please enter a valid email address.',

            'email.lowercase' =>
                'Please enter your email address in lowercase.',

            'email.unique' =>
                'This email address is already being used by another account.',

            'bio.max' =>
                'Your personal bio cannot exceed 500 characters.',

            'favorite_genre.max' =>
                'Your favorite genre cannot exceed 100 characters.',

            'avatar_color.required' =>
                'Please select an avatar color.',

            'avatar_color.in' =>
                'Please select one of the available avatar colors.',
        ];
    }
}
