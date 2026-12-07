<?php

namespace App\Services;

use App\Support\Countries;
use Illuminate\Support\Arr;

/**
 * Reads config/wizard.php: the response for GET /api/wizard/config, and option values and labels.
 */
class WizardConfigService
{
    /** Option set name that is filled from App\Support\Countries instead of the config. */
    private const COUNTRIES = 'countries';

    /** Field keys used only for validation, not sent to the wizard. */
    private const VALIDATION_ONLY_KEYS = ['max_length', 'min'];

    /**
     * The steps and fields, with each select's options as [{ value, label }]
     * (countries also carry their suggested `currency`).
     *
     * @return array{steps: list<array<string, mixed>>}
     */
    public function toArray(): array
    {
        return [
            'steps' => array_map(fn (array $step) => [
                ...$step,
                'fields' => array_map(fn (array $field) => [
                    ...Arr::except($field, self::VALIDATION_ONLY_KEYS),
                    'options' => isset($field['options']) ? $this->options($field['options']) : [],
                ], $step['fields']),
            ], config('wizard.steps')),
        ];
    }

    /**
     * Every field of every step, in order.
     *
     * @return list<array<string, mixed>>
     */
    public function fields(): array
    {
        return array_merge(...array_column(config('wizard.steps'), 'fields'));
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    public function options(string $set): array
    {
        if ($set === self::COUNTRIES) {
            return Countries::options();
        }

        return array_map(
            fn (string $value, string $label) => ['value' => $value, 'label' => $label],
            array_keys(config("wizard.options.{$set}")),
            config("wizard.options.{$set}"),
        );
    }

    /**
     * @return list<string>
     */
    public function optionValues(string $set): array
    {
        return $set === self::COUNTRIES ? Countries::codes() : array_keys(config("wizard.options.{$set}"));
    }

    /**
     * The label for a stored value, or the value itself when it isn't a known option (e.g. old rows).
     */
    public function optionLabel(string $set, ?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        if ($set === self::COUNTRIES) {
            return Countries::labelFor($value);
        }

        return config("wizard.options.{$set}")[$value] ?? $value;
    }
}
