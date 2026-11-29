<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SubmitWizardRequest extends FormRequest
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
            'role'               => 'required|string|max:255',
            'industry'           => 'required|string|max:255',
            'country'            => 'required|string|max:255',
            'experience_level'   => 'required|in:Entry Level,Mid Level,Senior Level,Executive',
            'stage'              => 'required|string|max:255',
            'feedback'           => 'required|in:Positive,Negative,Neutral,None',
            'notes'              => 'nullable|string|max:5000',
            'salary_discussed'   => 'required|in:Yes,No',
            'currency'           => 'nullable|string|max:10',
            'period'             => 'nullable|in:Monthly,Yearly',
            'salary_type'        => 'nullable|in:Gross,Net',
            'amount'             => 'nullable|numeric|min:0',
            'job_description'    => 'nullable|string|max:10000',
            'overall_impression' => 'nullable|string|max:5000',
            // PDF only: Chat Completions accepts only PDF files as file inputs.
            'cv'                 => 'nullable|file|mimes:pdf|max:5120',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'cv.file'  => 'Please upload your CV as a PDF.',
            'cv.mimes' => 'Please upload your CV as a PDF.',
            'cv.max'   => 'Your CV must be 5 MB or smaller.',
        ];
    }
}
