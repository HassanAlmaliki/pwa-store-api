<?php

namespace App\Http\Requests\Developer;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DeveloperPwaUpdateRequest extends FormRequest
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
            'name' => ['sometimes', 'required', 'string', 'max:150'],
            'category_id' => [
                'sometimes',
                'required',
                'integer',
                Rule::exists('categories', 'id')->where('is_active', true),
            ],
            'short_description' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'manifest_url' => ['sometimes', 'required', 'url', 'starts_with:https://', 'max:500'],
            'start_url' => ['sometimes', 'required', 'url', 'starts_with:https://', 'max:500'],
            'icon_url' => ['sometimes', 'nullable', 'url', 'starts_with:https://', 'max:500'],
            'screenshots' => ['sometimes', 'nullable', 'array', 'max:8'],
            'screenshots.*' => ['required', 'url', 'starts_with:https://', 'max:500'],
            'version' => ['sometimes', 'nullable', 'string', 'regex:/^\d+\.\d+\.\d+$/'],
        ];
    }
}
