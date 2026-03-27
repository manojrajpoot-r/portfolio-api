<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExperienceRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'company'     => 'required|string|max:200',
            'position'    => 'required|string|max:200',
            'description' => 'nullable|string|max:2000',
            'start_date'  => 'required|date',
            'end_date'    => 'nullable|date|after:start_date',
            'is_current'  => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'company.required'    => 'Company name required hai.',
            'position.required'   => 'Position required hai.',
            'start_date.required' => 'Start date required hai.',
            'end_date.after'      => 'End date, start date ke baad honi chahiye.',
        ];
    }
}