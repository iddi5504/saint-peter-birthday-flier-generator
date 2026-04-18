<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdateBirthdaySubmissionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Only admin users can update submissions
        return Auth::check() && Auth::user()->id === $this->route('birthday_submission')?->user_id;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'sometimes|string|max:255',
            'title' => 'nullable|string|max:255',
            'date_of_birth' => 'sometimes|date',
            'year_of_completion' => 'sometimes|integer|min:1900|max:' . date('Y'),
            'place_of_work' => 'sometimes|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }

    /**
     * Get custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.string' => 'Name must be a string',
            'date_of_birth.date' => 'Please provide a valid date',
            'year_of_completion.integer' => 'Year must be a number',
            'image.image' => 'The file must be an image',
            'image.mimes' => 'Image must be JPEG, PNG, JPG, or GIF',
            'image.max' => 'Image must not exceed 2MB',
        ];
    }
}
