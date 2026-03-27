<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $imageRule = $this->isMethod('post')
            ? 'required|image|mimes:jpg,jpeg,png,webp|max:2048'
            : 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048';

        return [
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'tech_stack'  => 'required|string|max:500',
            'github_url'  => 'nullable|url:http,https|max:500',
            'live_url'    => 'nullable|url:http,https|max:500',
            'is_featured' => 'boolean',
            'sort_order'  => 'integer|min:0',
            'image'       => $imageRule,
        ];
    }

    // Laravel 12: validation error automatically JSON return karta hai
    // agar Accept: application/json header ho — failedValidation override zarurat nahi
    // LEKIN manually karna best practice hai:
    public function messages(): array
    {
        return [
            'title.required'       => 'Project title required hai.',
            'tech_stack.required'  => 'Tech stack required hai.',
            'image.required'       => 'Project image required hai.',
        ];
    }
}