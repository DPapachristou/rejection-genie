<?php

namespace Tests\Feature;

use Tests\TestCase;

class WizardConfigTest extends TestCase
{
    private function config(): array
    {
        return $this->getJson('/api/wizard/config')->assertOk()->json();
    }

    /** @return array<string, array> Fields keyed by name. */
    private function fields(): array
    {
        return collect($this->config()['steps'])->flatMap(fn (array $step) => $step['fields'])->keyBy('name')->all();
    }

    public function test_config_returns_the_five_steps_in_order(): void
    {
        $steps = $this->config()['steps'];

        $this->assertSame(
            ['role_context', 'hiring_process', 'salary_benefits', 'job_description', 'your_impression'],
            array_column($steps, 'id'),
        );
        $this->assertSame(
            ['Role context', 'Hiring process', 'Salary & benefits', 'Job description', 'Your impression'],
            array_column($steps, 'title'),
        );

        foreach ($steps as $step) {
            $this->assertIsString($step['headline']);
            $this->assertIsString($step['description']);
            $this->assertNotEmpty($step['fields']);
        }
    }

    public function test_each_step_has_a_headline_for_the_wizard_heading(): void
    {
        $this->assertSame(
            [
                'role_context' => 'What role was it?',
                'hiring_process' => 'How far did you get?',
                'salary_benefits' => 'Did money come up?',
                'job_description' => 'What did they ask for?',
                'your_impression' => 'How did it feel?',
            ],
            array_column($this->config()['steps'], 'headline', 'id'),
        );
    }

    public function test_every_field_has_the_documented_shape(): void
    {
        foreach ($this->fields() as $name => $field) {
            $this->assertSame($name, $field['name']);
            $this->assertContains($field['type'], ['text', 'number', 'select', 'textarea', 'file'], $name);
            $this->assertContains($field['width'], ['full', 'half', 'third'], $name);
            $this->assertIsString($field['label']);
            $this->assertIsString($field['placeholder']);
            $this->assertIsBool($field['required']);
            $this->assertIsArray($field['options']);
            $this->assertSame($field['type'] === 'select', $field['options'] !== [], $name);
        }
    }

    public function test_field_names_are_the_submit_api_keys(): void
    {
        $this->assertSame([
            'role', 'industry', 'country', 'experience_level',
            'stage', 'feedback', 'notes',
            'salary_discussed', 'currency', 'period', 'salary_type', 'amount',
            'job_description', 'cv',
            'overall_impression',
        ], array_keys($this->fields()));
    }

    public function test_select_options_match_the_config_option_sets(): void
    {
        $fields = $this->fields();
        $expected = [
            'experience_level' => 'experience_level',
            'stage'            => 'stage',
            'feedback'         => 'feedback',
            'salary_discussed' => 'yes_no',
            'period'           => 'period',
            'salary_type'      => 'salary_type',
        ];

        foreach ($expected as $name => $set) {
            $options = config("wizard.options.{$set}");
            $this->assertSame(
                array_map(fn ($value, $label) => ['value' => $value, 'label' => $label], array_keys($options), $options),
                $fields[$name]['options'],
                $name,
            );
        }

        $this->assertSame(
            ['entry_level', 'mid_level', 'senior_level', 'executive'],
            array_column($fields['experience_level']['options'], 'value'),
        );
    }

    public function test_country_options_are_iso_codes_with_labels_and_currency_suggestions(): void
    {
        $options = collect($this->fields()['country']['options'])->keyBy('value');

        $this->assertCount(250, $options);
        $this->assertSame(['value' => 'GR', 'label' => 'Greece', 'currency' => 'EUR'], $options['GR']);
        $this->assertSame('United Kingdom', $options['GB']['label']);
        $this->assertSame('GBP', $options['GB']['currency']);
        $this->assertSame('South Korea', $options['KR']['label']);
        $this->assertSame('Nauru', $options['NR']['label']);
        $this->assertSame('VES', $options['VE']['currency']);
        $this->assertNull($options['AQ']['currency']);

        $labels = $options->pluck('label')->values()->all();
        $this->assertSame('Afghanistan', $labels[0]);
        $this->assertSame('Åland Islands', $labels[1]);
        $this->assertSame('Zimbabwe', end($labels));
    }

    public function test_layout_widths_match_the_desktop_layouts(): void
    {
        $widths = array_map(fn (array $field) => $field['width'], $this->fields());

        $this->assertSame([
            'role' => 'half', 'industry' => 'half', 'country' => 'half', 'experience_level' => 'half',
            'stage' => 'half', 'feedback' => 'half', 'notes' => 'full',
            'salary_discussed' => 'full', 'currency' => 'third', 'period' => 'third', 'salary_type' => 'third', 'amount' => 'full',
            'job_description' => 'full', 'cv' => 'full',
            'overall_impression' => 'full',
        ], $widths);
    }

    public function test_salary_details_are_required_only_when_salary_was_discussed(): void
    {
        $fields = $this->fields();

        foreach (['currency', 'period', 'salary_type', 'amount'] as $name) {
            $this->assertFalse($fields[$name]['required'], $name);
            $this->assertSame('salary_discussed', $fields[$name]['required_if']['field'], $name);
            $this->assertSame('yes', $fields[$name]['required_if']['value'], $name);
            $this->assertSame('Please fill this in, since salary was discussed.', $fields[$name]['required_if']['message'], $name);
        }
        $this->assertSame('number', $fields['amount']['type']);
    }

    public function test_cv_field_carries_the_upload_limits(): void
    {
        $cv = $this->fields()['cv'];

        $this->assertSame('file', $cv['type']);
        $this->assertSame(5120, $cv['max_kb']);
        $this->assertSame('application/pdf,.pdf', $cv['accept']);
    }

    public function test_validation_only_keys_are_not_sent(): void
    {
        foreach ($this->fields() as $name => $field) {
            $this->assertArrayNotHasKey('max_length', $field, $name);
            $this->assertArrayNotHasKey('min', $field, $name);
        }
    }

    public function test_config_file_holds_only_arrays_and_scalars_so_it_can_be_cached(): void
    {
        $nonPlain = [];
        $config = config('wizard');
        array_walk_recursive($config, function ($value, $key) use (&$nonPlain) {
            if (!is_scalar($value) && $value !== null) {
                $nonPlain[] = $key;
            }
        });

        $this->assertSame([], $nonPlain);
        $this->assertSame(config('wizard'), eval('return ' . var_export(config('wizard'), true) . ';'));
    }

    public function test_config_is_cacheable(): void
    {
        $response = $this->getJson('/api/wizard/config');

        $response->assertOk();
        $this->assertStringContainsString('public', $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('max-age=300', $response->headers->get('Cache-Control'));
    }

    public function test_config_is_not_throttled(): void
    {
        // SSR sends every visitor's request from the Nuxt server's IP, so a per-IP limit would be shared.
        for ($i = 0; $i < 61; $i++) {
            $response = $this->getJson('/api/wizard/config');
            $response->assertOk();
        }

        $response->assertHeaderMissing('X-RateLimit-Limit');
    }
}
