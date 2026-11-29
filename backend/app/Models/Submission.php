<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    use HasUuids;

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
}
