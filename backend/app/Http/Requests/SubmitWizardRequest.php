<?php

namespace App\Http\Requests;

use App\Services\WizardConfigService;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
     * Built from the wizard fields in config/wizard.php.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(WizardConfigService $wizard): array
    {
        $rules = [];

        foreach ($wizard->fields() as $field) {
            $rules[$field['name']] = [
                $field['required'] ? 'required' : 'nullable',
                ...match ($field['type']) {
                    'text', 'textarea' => ['string', 'max:' . $field['max_length']],
                    'number' => ['numeric', 'min:' . $field['min']],
                    'select' => [Rule::in($wizard->optionValues($field['options']))],
                    'file' => ['file', 'mimes:' . $this->extensions($field['accept']), 'max:' . $field['max_kb']],
                },
            ];
        }

        return $rules;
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

    /**
     * The file extensions in an `accept` attribute, e.g. "application/pdf,.pdf" -> "pdf".
     */
    private function extensions(string $accept): string
    {
        $extensions = array_filter(array_map('trim', explode(',', $accept)), fn (string $type) => str_starts_with($type, '.'));

        return implode(',', array_map(fn (string $extension) => ltrim($extension, '.'), $extensions));
    }
}
