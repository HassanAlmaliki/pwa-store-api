<?php

namespace App\Http\Requests\Developer;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DeveloperPwaStoreRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where('is_active', true),
            ],
            'short_description' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'manifest_url' => ['required', 'url', 'starts_with:https://', 'max:500'],
            'start_url' => ['required', 'url', 'starts_with:https://', 'max:500'],
            'icon_url' => ['nullable', 'url', 'starts_with:https://', 'max:500'],
            'screenshots' => ['nullable', 'array', 'max:8'],
            'screenshots.*' => ['required', 'url', 'starts_with:https://', 'max:500'],
            'version' => ['nullable', 'string', 'regex:/^\d{1,4}\.\d{1,4}\.\d{1,4}$/', 'max:30'],
        ];
    }
}
