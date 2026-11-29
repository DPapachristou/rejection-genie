<?php

namespace Tests\Unit;

use App\Support\StructuredAnalysis;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class StructuredAnalysisTest extends TestCase
{
    private function valid(): array
    {
        return [
            'likely_reasons' => [
                ['title' => 'A', 'explanation' => 'Because A.'],
                ['title' => 'B', 'explanation' => 'Because B.'],
            ],
            'next_steps' => [
                ['action' => 'Do X.', 'why' => 'X helps.'],
                ['action' => 'Do Y.', 'why' => 'Y helps.'],
                ['action' => 'Do Z.', 'why' => 'Z helps.'],
            ],
            'pep_talk' => 'Keep going.',
        ];
    }

    public function test_valid_data_is_returned_and_unknown_keys_are_dropped(): void
    {
        $data = $this->valid();
        $data['extra'] = 'ignored';
        $data['next_steps'][0]['extra'] = 'ignored';

        $this->assertSame($this->valid(), StructuredAnalysis::validate($data));
    }

    public static function invalidCases(): array
    {
        return [
            'missing pep_talk' => [fn (array $d) => array_diff_key($d, ['pep_talk' => 1])],
            'empty pep_talk' => [fn (array $d) => ['pep_talk' => '  '] + $d],
            'reasons not a list' => [fn (array $d) => ['likely_reasons' => ['title' => 'A']] + $d],
            'empty reasons' => [fn (array $d) => ['likely_reasons' => []] + $d],
            'reason missing explanation' => [fn (array $d) => ['likely_reasons' => [['title' => 'A']]] + $d],
            'step why not a string' => [fn (array $d) => ['next_steps' => [['action' => 'X', 'why' => 3]]] + $d],
            'step not an object' => [fn (array $d) => ['next_steps' => ['Do X']] + $d],
        ];
    }

    #[DataProvider('invalidCases')]
    public function test_invalid_data_returns_null(callable $mutate): void
    {
        $this->assertNull(StructuredAnalysis::validate($mutate($this->valid())));
    }

    public function test_six_reasons_are_trimmed_to_the_first_four(): void
    {
        $data = $this->valid();
        $data['likely_reasons'] = array_map(
            fn (int $i) => ['title' => "Reason {$i}", 'explanation' => "Because {$i}."],
            range(1, 6),
        );

        $reasons = StructuredAnalysis::validate($data)['likely_reasons'];

        $this->assertCount(4, $reasons);
        $this->assertSame(['Reason 1', 'Reason 2', 'Reason 3', 'Reason 4'], array_column($reasons, 'title'));
    }

    public function test_seven_next_steps_are_trimmed_to_the_first_five(): void
    {
        $data = $this->valid();
        $data['next_steps'] = array_map(
            fn (int $i) => ['action' => "Step {$i}", 'why' => "Helps {$i}."],
            range(1, 7),
        );

        $steps = StructuredAnalysis::validate($data)['next_steps'];

        $this->assertCount(5, $steps);
        $this->assertSame(['Step 1', 'Step 2', 'Step 3', 'Step 4', 'Step 5'], array_column($steps, 'action'));
    }

    public function test_empty_next_steps_list_is_rejected(): void
    {
        $data = $this->valid();
        $data['next_steps'] = [];

        $this->assertNull(StructuredAnalysis::validate($data));
    }

    public function test_from_json_rejects_markdown_and_plain_messages(): void
    {
        $this->assertNull(StructuredAnalysis::fromJson("## Heading\n\nSome markdown"));
        $this->assertNull(StructuredAnalysis::fromJson('Daily analysis limit reached.'));
        $this->assertNull(StructuredAnalysis::fromJson('{not json'));
        $this->assertNull(StructuredAnalysis::fromJson(null));
        $this->assertSame($this->valid(), StructuredAnalysis::fromJson(json_encode($this->valid())));
    }

    public function test_schema_is_strict_and_requires_every_property(): void
    {
        $format = StructuredAnalysis::responseFormat();
        $schema = $format['json_schema']['schema'];

        $this->assertTrue($format['json_schema']['strict']);
        $this->assertFalse($schema['additionalProperties']);
        $this->assertSame(array_keys($schema['properties']), $schema['required']);
    }

    public function test_schema_does_not_use_min_or_max_items(): void
    {
        $json = json_encode(StructuredAnalysis::responseFormat());

        $this->assertStringNotContainsString('minItems', $json);
        $this->assertStringNotContainsString('maxItems', $json);
    }
}
