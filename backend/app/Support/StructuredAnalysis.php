<?php

namespace App\Support;

/**
 * The structured analysis returned by OpenAI and stored as JSON in `submissions.analysis`.
 * Owns both the JSON schema sent to OpenAI and the PHP-side validation of what comes back
 * (or of what is read back from the database).
 */
final class StructuredAnalysis
{
    public const MIN_REASONS = 2;
    public const MAX_REASONS = 4;
    public const MIN_STEPS = 3;
    public const MAX_STEPS = 5;

    /**
     * The `response_format` payload for OpenAI Structured Outputs.
     *
     * The expected counts are only described (here and in the prompt), not enforced with
     * minItems/maxItems: those keywords may be rejected in strict mode, which would fail
     * every request. validate() enforces at least one item and trims extras instead.
     */
    public static function responseFormat(): array
    {
        return [
            'type' => 'json_schema',
            'json_schema' => [
                'name' => 'rejection_analysis',
                'strict' => true,
                'schema' => [
                    'type' => 'object',
                    'additionalProperties' => false,
                    'required' => ['likely_reasons', 'next_steps', 'pep_talk'],
                    'properties' => [
                        'likely_reasons' => [
                            'type' => 'array',
                            'description' => sprintf(
                                'Between %d and %d of the most likely reasons the user was rejected, most likely first.',
                                self::MIN_REASONS,
                                self::MAX_REASONS,
                            ),
                            'items' => self::objectSchema([
                                'title' => 'A short headline for the reason, under 10 words.',
                                'explanation' => 'Two to four sentences explaining why this is likely, based on what the user shared.',
                            ]),
                        ],
                        'next_steps' => [
                            'type' => 'array',
                            'description' => sprintf(
                                'Between %d and %d concrete actions the user can take before their next application.',
                                self::MIN_STEPS,
                                self::MAX_STEPS,
                            ),
                            'items' => self::objectSchema([
                                'action' => 'One concrete, doable action, phrased as an instruction.',
                                'why' => 'One sentence on why this action helps in their situation.',
                            ]),
                        ],
                        'pep_talk' => [
                            'type' => 'string',
                            'description' => 'Two to three warm, honest, encouraging sentences.',
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * Validates decoded analysis data. Returns the data restricted to the known keys, with
     * each list trimmed to its maximum length, or null when anything required is missing,
     * has the wrong type, or a list is empty.
     */
    public static function validate(mixed $data): ?array
    {
        if (!is_array($data) || !self::isNonEmptyString($data['pep_talk'] ?? null)) {
            return null;
        }

        $reasons = self::validateList($data['likely_reasons'] ?? null, ['title', 'explanation'], self::MAX_REASONS);
        $steps = self::validateList($data['next_steps'] ?? null, ['action', 'why'], self::MAX_STEPS);

        if ($reasons === null || $steps === null) {
            return null;
        }

        return [
            'likely_reasons' => $reasons,
            'next_steps' => $steps,
            'pep_talk' => trim($data['pep_talk']),
        ];
    }

    /**
     * Decodes and validates a stored JSON string. Returns null for anything that is not
     * a valid structured analysis (e.g. legacy markdown or a plain message).
     */
    public static function fromJson(?string $json): ?array
    {
        if ($json === null || !str_starts_with(ltrim($json), '{')) {
            return null;
        }

        return self::validate(json_decode($json, true));
    }

    private static function objectSchema(array $fields): array
    {
        return [
            'type' => 'object',
            'additionalProperties' => false,
            'required' => array_keys($fields),
            'properties' => array_map(
                fn (string $description) => ['type' => 'string', 'description' => $description],
                $fields,
            ),
        ];
    }

    /**
     * Requires at least one item; items beyond $max are dropped (and not validated).
     *
     * @param  list<string>  $keys
     */
    private static function validateList(mixed $items, array $keys, int $max): ?array
    {
        if (!is_array($items) || $items === [] || !array_is_list($items)) {
            return null;
        }

        $result = [];

        foreach (array_slice($items, 0, $max) as $item) {
            if (!is_array($item)) {
                return null;
            }

            $entry = [];
            foreach ($keys as $key) {
                if (!self::isNonEmptyString($item[$key] ?? null)) {
                    return null;
                }
                $entry[$key] = trim($item[$key]);
            }
            $result[] = $entry;
        }

        return $result;
    }

    private static function isNonEmptyString(mixed $value): bool
    {
        return is_string($value) && trim($value) !== '';
    }
}
