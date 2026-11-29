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
            $submission->update(['analysis' => 'Daily analysis limit reached. Please try again tomorrow.']);

            return response()->json([
                'success'  => true,
                'id'       => $submission->public_id,
                'analysis' => $submission->analysis,
            ], 201);
        }

        try {
            $cvFile = $request->file('cv');
            $analysis = $analysisService->analyze($validated, $cvFile);
            $submission->update(['analysis' => $analysis]);
            Cache::put($dailyKey, $dailyCalls + 1, now()->endOfDay());
        } catch (\Throwable $e) {
            Log::error('OpenAI analysis failed for submission #' . $submission->id, [
                'error' => $e->getMessage(),
            ]);
            $submission->update(['analysis' => 'Analysis could not be generated at this time. Please try again later.']);
        }

        return response()->json([
            'success'  => true,
            'id'       => $submission->public_id,
            'analysis' => $submission->analysis,
        ], 201);
    }

    public function getSubmission($id)
    {
        $submission = Submission::where('public_id', $id)->firstOrFail();

        return response()->json([
            'id'       => $submission->public_id,
            'analysis' => $submission->analysis,
        ], 200);
    }
}
