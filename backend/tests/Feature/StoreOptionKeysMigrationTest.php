<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class StoreOptionKeysMigrationTest extends TestCase
{
    use RefreshDatabase;

    private function migration(): object
    {
        return require database_path('migrations/2026_12_05_000000_store_option_keys_in_submissions.php');
    }

    private function insert(array $values): int
    {
        return DB::table('submissions')->insertGetId($values + [
            'public_id'        => (string) Str::uuid(),
            'role'             => 'Backend Developer',
            'industry'         => 'Software',
            'country'          => 'Greece',
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);
    }

    private function row(int $id): array
    {
        return (array) DB::table('submissions')
            ->where('id', $id)
            ->first(['experience_level', 'stage', 'feedback', 'salary_discussed', 'period', 'salary_type']);
    }

    public function test_up_maps_old_labels_to_keys_and_down_restores_them(): void
    {
        $old = [
            'experience_level' => 'Senior Level',
            'stage'            => 'Interview with hiring manager / team lead',
            'feedback'         => 'None',
            'salary_discussed' => 'Yes',
            'period'           => 'Yearly',
            'salary_type'      => 'Net',
        ];
        $id = $this->insert($old);
        $otherId = $this->insert([
            'experience_level' => 'Entry Level',
            'stage'            => 'Final interview - Senior Management',
            'feedback'         => 'Positive',
            'salary_discussed' => 'No',
            'period'           => null,
            'salary_type'      => null,
        ]);

        $this->migration()->up();

        $this->assertSame([
            'experience_level' => 'senior_level',
            'stage'            => 'hiring_manager_interview',
            'feedback'         => 'none',
            'salary_discussed' => 'yes',
            'period'           => 'yearly',
            'salary_type'      => 'net',
        ], $this->row($id));
        $this->assertSame([
            'experience_level' => 'entry_level',
            'stage'            => 'final_interview',
            'feedback'         => 'positive',
            'salary_discussed' => 'no',
            'period'           => null,
            'salary_type'      => null,
        ], $this->row($otherId));

        $this->migration()->down();

        $this->assertSame($old, $this->row($id));
    }

    public function test_unknown_values_and_rows_already_using_keys_are_left_alone(): void
    {
        $id = $this->insert([
            'experience_level' => 'mid_level',
            'stage'            => 'Technical Interview',
            'feedback'         => 'neutral',
            'salary_discussed' => 'no',
        ]);

        $this->migration()->up();

        $this->assertSame([
            'experience_level' => 'mid_level',
            'stage'            => 'Technical Interview',
            'feedback'         => 'neutral',
            'salary_discussed' => 'no',
            'period'           => null,
            'salary_type'      => null,
        ], $this->row($id));
    }
}
