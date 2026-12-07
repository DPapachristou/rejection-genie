<?php

namespace App\Support;

use Illuminate\Support\Str;
use League\ISO3166\ISO3166;

/**
 * Countries for the wizard: ISO 3166-1 alpha-2 codes and names from league/iso3166, with the
 * label and currency overrides from config/wizard.php, sorted by label.
 */
class Countries
{
    /** @var list<array{value: string, label: string, currency: ?string}>|null */
    private static ?array $options = null;

    /**
     * Sorted by label, ignoring accents and case.
     *
     * @return list<array{value: string, label: string, currency: ?string}>
     */
    public static function options(): array
    {
        if (self::$options !== null) {
            return self::$options;
        }

        $labelOverrides = config('wizard.countries.label_overrides', []);
        $currencyOverrides = config('wizard.countries.currency_overrides', []);

        $options = array_map(fn (array $country) => [
            'value' => $country['alpha2'],
            'label' => $labelOverrides[$country['alpha2']] ?? $country['name'],
            'currency' => array_key_exists($country['alpha2'], $currencyOverrides)
                ? $currencyOverrides[$country['alpha2']]
                : ($country['currency'][0] ?? null),
        ], (new ISO3166())->all());

        usort($options, fn (array $a, array $b) => strcasecmp(Str::ascii($a['label']), Str::ascii($b['label'])));

        return self::$options = $options;
    }

    /**
     * @return list<string>
     */
    public static function codes(): array
    {
        return array_column(self::options(), 'value');
    }

    /**
     * The display name for a code, or the value itself when it isn't a known code (e.g. old rows that stored a name).
     */
    public static function labelFor(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        return array_column(self::options(), 'label', 'value')[$value] ?? $value;
    }
}
