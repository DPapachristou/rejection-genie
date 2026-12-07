<?php

/*
|--------------------------------------------------------------------------
| Wizard
|--------------------------------------------------------------------------
|
| The steps, fields and option sets of the rejection wizard. Served by
| GET /api/wizard/config (App\Services\WizardConfigService) and used by
| SubmitWizardRequest for validation. Plain arrays and scalars only, so
| `php artisan config:cache` works.
|
| Steps: id, title (the step's name, in the progress list), headline (the
| question shown as the step's heading), description and fields.
|
| Fields:
| - name: the submit API key
| - type: text | number | select | textarea | file
| - width: the field's share of a row on desktop: full, half (two per row) or
|   third. On mobile every field is full width.
| - options (select): an option set below, or "countries" (App\Support\Countries)
| - required_if: required when another field has a given value. Checked by the
|   wizard; the API accepts these fields empty, as before.
| - max_length (text, textarea), min (number): validation only, not sent to the wizard
| - accept, max_kb, help (file)
|
*/

$salaryDiscussed = ['field' => 'salary_discussed', 'value' => 'yes', 'message' => 'Please fill this in, since salary was discussed.'];

return [

    'steps' => [
        [
            'id' => 'role_context',
            'title' => 'Role context',
            'headline' => 'What role was it?',
            'description' => 'Give us some context about the role you applied for.',
            'fields' => [
                ['name' => 'role', 'type' => 'text', 'label' => 'Role title', 'placeholder' => 'e.g. Frontend Developer', 'required' => true, 'width' => 'half', 'max_length' => 255],
                ['name' => 'industry', 'type' => 'text', 'label' => 'Industry', 'placeholder' => 'e.g. Fintech', 'required' => true, 'width' => 'half', 'max_length' => 255],
                ['name' => 'country', 'type' => 'select', 'label' => 'Country', 'placeholder' => 'Select country', 'required' => true, 'width' => 'half', 'options' => 'countries'],
                ['name' => 'experience_level', 'type' => 'select', 'label' => 'Experience level', 'placeholder' => 'Select experience level', 'required' => true, 'width' => 'half', 'options' => 'experience_level'],
            ],
        ],
        [
            'id' => 'hiring_process',
            'title' => 'Hiring process',
            'headline' => 'How far did you get?',
            'description' => 'Tell us about the hiring process you went through.',
            'fields' => [
                ['name' => 'stage', 'type' => 'select', 'label' => 'Stage reached', 'placeholder' => 'Select stage', 'required' => true, 'width' => 'half', 'options' => 'stage'],
                ['name' => 'feedback', 'type' => 'select', 'label' => 'Feedback received?', 'placeholder' => 'Select feedback', 'required' => true, 'width' => 'half', 'options' => 'feedback'],
                ['name' => 'notes', 'type' => 'textarea', 'label' => 'If yes, what feedback did you get?', 'placeholder' => 'What did they say? Quote it if you can', 'required' => false, 'width' => 'full', 'max_length' => 5000],
            ],
        ],
        [
            'id' => 'salary_benefits',
            'title' => 'Salary & benefits',
            'headline' => 'Did money come up?',
            'description' => 'Share what was discussed about pay.',
            'fields' => [
                ['name' => 'salary_discussed', 'type' => 'select', 'label' => 'Did compensation come up?', 'placeholder' => 'Select yes or no', 'required' => true, 'width' => 'full', 'options' => 'yes_no'],
                ['name' => 'currency', 'type' => 'text', 'label' => 'Currency', 'placeholder' => 'e.g. USD, EUR', 'required' => false, 'width' => 'third', 'max_length' => 10,
                    'required_if' => $salaryDiscussed],
                ['name' => 'period', 'type' => 'select', 'label' => 'Period', 'placeholder' => 'Select period', 'required' => false, 'width' => 'third', 'options' => 'period',
                    'required_if' => $salaryDiscussed],
                ['name' => 'salary_type', 'type' => 'select', 'label' => 'Gross / net', 'placeholder' => 'Select gross or net', 'required' => false, 'width' => 'third', 'options' => 'salary_type',
                    'required_if' => $salaryDiscussed],
                ['name' => 'amount', 'type' => 'number', 'label' => 'Amount you asked for', 'placeholder' => 'e.g. 2000', 'required' => false, 'width' => 'full', 'min' => 0,
                    'required_if' => $salaryDiscussed],
            ],
        ],
        [
            'id' => 'job_description',
            'title' => 'Job description',
            'headline' => 'What did they ask for?',
            'description' => 'Share the job description you were applying for.',
            'fields' => [
                ['name' => 'job_description', 'type' => 'textarea', 'label' => 'Job description', 'placeholder' => 'Paste the job ad here', 'required' => false, 'width' => 'full', 'max_length' => 10000],
                // PDF only: Chat Completions accepts only PDF files as file inputs.
                ['name' => 'cv', 'type' => 'file', 'label' => 'Upload your CV/Resume (optional)', 'placeholder' => 'Choose file...', 'required' => false, 'width' => 'full',
                    'accept' => 'application/pdf,.pdf', 'max_kb' => 5120, 'help' => 'PDF only, max 5 MB'],
            ],
        ],
        [
            'id' => 'your_impression',
            'title' => 'Your impression',
            'headline' => 'How did it feel?',
            'description' => 'Share your overall impression of the company and the interview process.',
            'fields' => [
                ['name' => 'overall_impression', 'type' => 'textarea', 'label' => 'Your impressions of the hiring process', 'placeholder' => 'What felt off? Anything they said?', 'required' => false, 'width' => 'full', 'max_length' => 5000],
            ],
        ],
    ],

    /*
    | Option sets: stored value => English label. Changing a label is safe;
    | changing a value needs a migration for the rows that store it.
    */
    'options' => [
        'experience_level' => [
            'entry_level' => 'Entry Level',
            'mid_level' => 'Mid Level',
            'senior_level' => 'Senior Level',
            'executive' => 'Executive',
        ],
        'stage' => [
            'phone_screening' => 'Phone Screening',
            'hr_interview' => 'HR Interview',
            'technical_assessment' => 'Technical test or assessment',
            'hiring_manager_interview' => 'Interview with hiring manager / team lead',
            'final_interview' => 'Final interview - Senior Management',
            'offer' => 'Offer',
        ],
        'feedback' => [
            'positive' => 'Positive',
            'negative' => 'Negative',
            'neutral' => 'Neutral',
            'none' => 'None',
        ],
        'yes_no' => [
            'yes' => 'Yes',
            'no' => 'No',
        ],
        'period' => [
            'monthly' => 'Monthly',
            'yearly' => 'Yearly',
        ],
        'salary_type' => [
            'gross' => 'Gross',
            'net' => 'Net',
        ],
    ],

    /*
    | Countries come from league/iso3166 (ISO 3166-1 alpha-2 codes and names).
    */
    'countries' => [
        // Shown instead of the ISO name. Keep this short: only names people would
        // search for differently in a dropdown, and data errors.
        'label_overrides' => [
            'BO' => 'Bolivia',
            'GB' => 'United Kingdom',
            'IR' => 'Iran',
            'KP' => 'North Korea',
            'KR' => 'South Korea',
            'LA' => 'Laos',
            'MD' => 'Moldova',
            'NR' => 'Nauru', // league/iso3166 4.7.1 has "Naoero".
            'RU' => 'Russia',
            'SY' => 'Syria',
            'TZ' => 'Tanzania',
            'US' => 'United States',
            'VE' => 'Venezuela',
            'VN' => 'Vietnam',
        ],

        // league/iso3166 lists every currency in use, alphabetically; the first one is
        // suggested, except here (null: no suggestion).
        'currency_overrides' => [
            'AQ' => null,
            'IO' => 'USD',
            'VE' => 'VES',
            'ZW' => 'ZWG',
        ],
    ],

];
