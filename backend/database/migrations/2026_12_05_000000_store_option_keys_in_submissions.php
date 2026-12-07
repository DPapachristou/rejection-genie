<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Option columns used to store the English labels; they now store the enum keys (App\Enums).
 * The mapping is copied here on purpose, so this migration keeps working if the enums change.
 * Values that match no label (e.g. a free-text stage from before validation) are left as they are.
 */
return new class extends Migration
{
    private const LABELS_TO_KEYS = [
        'experience_level' => [
            'Entry Level' => 'entry_level',
            'Mid Level' => 'mid_level',
            'Senior Level' => 'senior_level',
            'Executive' => 'executive',
        ],
        'stage' => [
            'Phone Screening' => 'phone_screening',
            'HR Interview' => 'hr_interview',
            'Technical test or assessment' => 'technical_assessment',
            'Interview with hiring manager / team lead' => 'hiring_manager_interview',
            'Final interview - Senior Management' => 'final_interview',
            'Offer' => 'offer',
        ],
        'feedback' => [
            'Positive' => 'positive',
            'Negative' => 'negative',
            'Neutral' => 'neutral',
            'None' => 'none',
        ],
        'salary_discussed' => [
            'Yes' => 'yes',
            'No' => 'no',
        ],
        'period' => [
            'Monthly' => 'monthly',
            'Yearly' => 'yearly',
        ],
        'salary_type' => [
            'Gross' => 'gross',
            'Net' => 'net',
        ],
    ];

    public function up(): void
    {
        $this->remap(fn (array $map) => $map);
    }

    public function down(): void
    {
        $this->remap(fn (array $map) => array_flip($map));
    }

    private function remap(callable $direction): void
    {
        DB::transaction(function () use ($direction) {
            foreach (self::LABELS_TO_KEYS as $column => $map) {
                foreach ($direction($map) as $from => $to) {
                    DB::table('submissions')->where($column, $from)->update([$column => $to]);
                }
            }
        });
    }
};
