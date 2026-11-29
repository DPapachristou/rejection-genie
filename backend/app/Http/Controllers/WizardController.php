<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\SubmitWizardRequest;
use App\Models\Submission;
use App\Services\RejectionAnalysisService;

class WizardController extends Controller
{
    public function submit(SubmitWizardRequest $request, RejectionAnalysisService $analysisService)
    {
        $validated = $request->validated();

        $submission = Submission::create(collect($validated)->except('cv')->toArray());

        // Daily rate limit: 50 API calls per day
        $dailyKey = 'openai_calls:' . now()->format('Y-m-d');
        $dailyCalls = Cache::get($dailyKey, 0);

        if ($dailyCalls >= 50) {
            $submission->update(['analysis' => Submission::DAILY_LIMIT_MESSAGE]);

            return $this->submitResponse($submission);
        }

        try {
            $cvFile = $request->file('cv');
            $analysis = $analysisService->analyze($validated, $cvFile);
            $submission->update([
                'analysis' => json_encode($analysis, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            ]);
            Cache::put($dailyKey, $dailyCalls + 1, now()->endOfDay());
        } catch (\Throwable $e) {
            Log::error('OpenAI analysis failed for submission #' . $submission->id, [
                'error' => $e->getMessage(),
            ]);
            $submission->update(['analysis' => Submission::FAILURE_MESSAGE]);
        }

        return $this->submitResponse($submission);
    }

    public function getSubmission($id)
    {
        $submission = Submission::where('public_id', $id)->firstOrFail();

        return response()->json([
            'id' => $submission->public_id,
            ...$submission->presentAnalysis(),
            'context' => $submission->publicContext(),
        ], 200);
    }

    private function submitResponse(Submission $submission)
    {
        return response()->json([
            'success' => true,
            'id' => $submission->public_id,
            ...$submission->presentAnalysis(),
        ], 201);
    }
}
