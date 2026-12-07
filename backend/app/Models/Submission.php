<?php

namespace App\Models;

use App\Services\WizardConfigService;
use App\Support\StructuredAnalysis;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    use HasUuids;

    /** Stored in `analysis` when the daily OpenAI limit is reached. */
    public const DAILY_LIMIT_MESSAGE = 'Daily analysis limit reached. Please try again tomorrow.';

    /** Stored in `analysis` when OpenAI fails or returns an invalid analysis. */
    public const FAILURE_MESSAGE = 'Analysis could not be generated at this time. Please try again later.';

    public const STATUS_READY = 'ready';
    public const STATUS_LEGACY = 'legacy';
    public const STATUS_MESSAGE = 'message';

    protected $fillable = [
        'role', 'industry', 'country', 'experience_level',
        'stage', 'feedback', 'notes',
        'salary_discussed', 'currency', 'period', 'salary_type', 'amount',
        'job_description', 'overall_impression',
        'analysis',
    ];

    /**
     * Columns that receive a UUID on create. The integer primary key stays auto-increment.
     */
    public function uniqueIds(): array
    {
        return ['public_id'];
    }

    /**
     * Classifies the stored `analysis`:
     * - ready: valid structured JSON (the decoded array is returned)
     * - message: one of the plain failure/limit messages (or nothing stored)
     * - legacy: free-form markdown from before structured output
     *
     * @return array{status: string, analysis: array|string}
     */
    public function presentAnalysis(): array
    {
        $structured = StructuredAnalysis::fromJson($this->analysis);

        if ($structured !== null) {
            return ['status' => self::STATUS_READY, 'analysis' => $structured];
        }

        if ($this->analysis === null || trim($this->analysis) === '') {
            return ['status' => self::STATUS_MESSAGE, 'analysis' => self::FAILURE_MESSAGE];
        }

        if (in_array($this->analysis, [self::DAILY_LIMIT_MESSAGE, self::FAILURE_MESSAGE], true)) {
            return ['status' => self::STATUS_MESSAGE, 'analysis' => $this->analysis];
        }

        return ['status' => self::STATUS_LEGACY, 'analysis' => $this->analysis];
    }

    /**
     * Non-sensitive fields shown alongside the analysis. Never add salary, notes,
     * free-text answers or anything CV-related here: results are shared by link.
     *
     * @return array{role: string, stage: string, feedback: string}
     */
    public function publicContext(): array
    {
        $wizard = app(WizardConfigService::class);

        return [
            'role' => $this->role,
            'stage' => $wizard->optionLabel('stage', $this->stage),
            'feedback' => $wizard->optionLabel('feedback', $this->feedback),
        ];
    }
}
