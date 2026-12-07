<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\SubmitWizardRequest;
use App\Models\Submission;
use App\Services\RejectionAnalysisService;
use App\Services\WizardConfigService;

class WizardController extends Controller
{
    public function submit(SubmitWizardRequest $request, RejectionAnalysisService $analysisService)
    {
        $validated = $request->validated();

        $submission = Submission::create(collect($validated)->except('cv')->toArray());

        // Daily OpenAI limit. Every attempt counts, failed or cut-off calls included (they are billed too).
        // add() + increment() keeps the count atomic across concurrent requests.
        $dailyKey = 'openai_calls:' . now()->format('Y-m-d');
        Cache::add($dailyKey, 0, now()->endOfDay());
        $dailyCalls = Cache::increment($dailyKey);

        if ($dailyCalls > config('services.openai.daily_limit')) {
            $submission->update(['analysis' => Submission::DAILY_LIMIT_MESSAGE]);

            return $this->submitResponse($submission);
        }

        try {
            $cvFile = $request->file('cv');
            $analysis = $analysisService->analyze($validated, $cvFile);
            $submission->update([
                'analysis' => json_encode($analysis, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            ]);
        } catch (\Throwable $e) {
            Log::error('OpenAI analysis failed for submission #' . $submission->id, [
                'error' => $e->getMessage(),
            ]);
            $submission->update(['analysis' => Submission::FAILURE_MESSAGE]);
        }

        return $this->submitResponse($submission);
    }

    public function config(WizardConfigService $wizard)
    {
        // Changes only on deploy; short enough that an old config doesn't outlive a deploy for long.
        return response()
            ->json($wizard->toArray())
            ->header('Cache-Control', 'public, max-age=300');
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
