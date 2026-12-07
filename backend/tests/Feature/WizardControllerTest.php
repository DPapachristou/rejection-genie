<?php

namespace Tests\Feature;

use App\Models\Submission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use PHPUnit\Framework\Attributes\DataProvider;
use Illuminate\Support\Str;
use Tests\TestCase;

class WizardControllerTest extends TestCase
{
    use RefreshDatabase;

    private const FAKE_ANALYSIS = [
        'likely_reasons' => [
            ['title' => 'Testing experience was unclear', 'explanation' => 'The role asked for testing and it did not come up.'],
            ['title' => 'Strong competition at this stage', 'explanation' => 'Technical rounds often have several good candidates.'],
        ],
        'next_steps' => [
            ['action' => 'Add a project with unit tests.', 'why' => 'It shows the skill they asked for.'],
            ['action' => 'Prepare two debugging stories.', 'why' => 'Technical interviews often ask for them.'],
            ['action' => 'Ask for feedback politely.', 'why' => 'It often works after a few days.'],
        ],
        'pep_talk' => 'Reaching the technical round means your CV works. Keep going.',
    ];

    private const LEGACY_MARKDOWN = "## What likely went wrong\n\nYou did great — here is what to try next.";

    /** The message content the faked OpenAI API replies with. */
    private string $openAiContent;

    /** The finish_reason the faked OpenAI API replies with. */
    private string $openAiFinishReason = 'stop';

    protected function setUp(): void
    {
        parent::setUp();

        $this->openAiContent = json_encode(self::FAKE_ANALYSIS);

        Http::preventStrayRequests();
        Http::fake([
            'api.openai.com/*' => fn () => Http::response([
                'choices' => [
                    ['message' => ['content' => $this->openAiContent], 'finish_reason' => $this->openAiFinishReason],
                ],
                'usage' => [
                    'completion_tokens' => 16000,
                    'completion_tokens_details' => ['reasoning_tokens' => 15200],
                ],
            ]),
        ]);
    }

    private function fakeOpenAiContent(string $content): void
    {
        $this->openAiContent = $content;
    }

    private function validPayload(): array
    {
        return [
            'role'             => 'Backend Developer',
            'industry'         => 'Software',
            'country'          => 'GR',
            'experience_level' => 'mid_level',
            'stage'            => 'technical_assessment',
            'feedback'         => 'none',
            'salary_discussed' => 'no',
        ];
    }

    public function test_valid_submit_returns_201_with_uuid_and_stores_structured_analysis(): void
    {
        $response = $this->postJson('/api/wizard/submit', $this->validPayload());

        $response->assertStatus(201)
            ->assertJson(['success' => true, 'status' => 'ready', 'analysis' => self::FAKE_ANALYSIS]);

        $id = $response->json('id');
        $this->assertTrue(Str::isUuid($id));

        $stored = Submission::where('public_id', $id)->firstOrFail()->analysis;
        $this->assertSame(self::FAKE_ANALYSIS, json_decode($stored, true));

        Http::assertSentCount(1);
    }

    /** Submits once and returns the JSON body sent to OpenAI. */
    private function submitAndCaptureOpenAiBody(): array
    {
        $this->postJson('/api/wizard/submit', $this->validPayload())->assertStatus(201);

        Http::assertSentCount(1);

        return Http::recorded()[0][0]->data();
    }

    public function test_gpt_4o_mini_request_sends_temperature_and_no_reasoning_effort(): void
    {
        config([
            'services.openai.model' => 'gpt-4o-mini',
            'services.openai.max_tokens' => 16000,
            'services.openai.reasoning_effort' => 'low',
        ]);

        $body = $this->submitAndCaptureOpenAiBody();

        $this->assertSame('gpt-4o-mini', $body['model']);
        $this->assertSame(0.7, $body['temperature']);
        $this->assertSame(16000, $body['max_completion_tokens']);
        $this->assertArrayNotHasKey('max_tokens', $body);
        $this->assertArrayNotHasKey('reasoning_effort', $body);
        $this->assertSame('json_schema', $body['response_format']['type']);
        $this->assertTrue($body['response_format']['json_schema']['strict']);
    }

    public static function reasoningModels(): array
    {
        return [
            'gpt-5.4-mini' => ['gpt-5.4-mini'],
            'gpt-6.1-terra' => ['gpt-6.1-terra'],
        ];
    }

    #[DataProvider('reasoningModels')]
    public function test_reasoning_model_request_sends_reasoning_effort_and_no_temperature(string $model): void
    {
        config([
            'services.openai.model' => $model,
            'services.openai.max_tokens' => 12000,
            'services.openai.reasoning_effort' => 'medium',
        ]);

        $body = $this->submitAndCaptureOpenAiBody();

        $this->assertSame($model, $body['model']);
        $this->assertSame('medium', $body['reasoning_effort']);
        $this->assertSame(12000, $body['max_completion_tokens']);
        $this->assertArrayNotHasKey('temperature', $body);
        $this->assertArrayNotHasKey('max_tokens', $body);
        $this->assertTrue($body['response_format']['json_schema']['strict']);
    }

    public function test_empty_reasoning_effort_is_not_sent(): void
    {
        config(['services.openai.model' => 'gpt-5.4-mini', 'services.openai.reasoning_effort' => '']);

        $body = $this->submitAndCaptureOpenAiBody();

        $this->assertArrayNotHasKey('reasoning_effort', $body);
        $this->assertArrayNotHasKey('temperature', $body);
    }

    public function test_docx_cv_upload_returns_422_without_calling_openai(): void
    {
        $docx = UploadedFile::fake()->create(
            'cv.docx',
            100,
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        );

        $this->post('/api/wizard/submit', $this->validPayload() + ['cv' => $docx], ['Accept' => 'application/json'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['cv' => 'Please upload your CV as a PDF.']);

        $this->assertDatabaseCount('submissions', 0);
        Http::assertNothingSent();
    }

    public function test_pdf_cv_upload_is_sent_to_openai_as_a_file_part(): void
    {
        $pdfBytes = "%PDF-1.4\n1 0 obj << /Type /Catalog >> endobj\ntrailer << /Root 1 0 R >>\n%%EOF\n";
        $pdf = UploadedFile::fake()->createWithContent('my-cv.pdf', $pdfBytes);

        $this->post('/api/wizard/submit', $this->validPayload() + ['cv' => $pdf], ['Accept' => 'application/json'])
            ->assertStatus(201)
            ->assertJson(['status' => 'ready']);

        $userContent = Http::recorded()[0][0]->data()['messages'][1]['content'];

        $this->assertIsArray($userContent);
        $this->assertSame('text', $userContent[0]['type']);
        $this->assertStringContainsString('A CV/resume has been attached', $userContent[0]['text']);
        $this->assertSame([
            'type' => 'file',
            'file' => [
                'filename'  => 'my-cv.pdf',
                'file_data' => 'data:application/pdf;base64,' . base64_encode($pdfBytes),
            ],
        ], $userContent[1]);
    }

    public function test_cut_off_reply_is_logged_and_stores_failure_message(): void
    {
        Log::spy();
        $this->openAiFinishReason = 'length';
        // Even a reply that happens to be valid JSON is rejected when it was cut off.
        $id = $this->postJson('/api/wizard/submit', $this->validPayload())
            ->assertStatus(201)
            ->assertJson(['status' => 'message', 'analysis' => Submission::FAILURE_MESSAGE])
            ->json('id');

        $this->assertDatabaseHas('submissions', ['public_id' => $id, 'analysis' => Submission::FAILURE_MESSAGE]);

        Log::shouldHaveReceived('error')->once()->withArgs(
            fn (string $message, array $context) => str_contains($context['error'], 'finish_reason: length')
                && str_contains($context['error'], 'reasoning: 15200')
        );
    }

    public function test_get_submission_returns_ready_status_analysis_and_context(): void
    {
        $id = $this->postJson('/api/wizard/submit', $this->validPayload())->json('id');

        $this->getJson("/api/wizard/submission/{$id}")
            ->assertOk()
            ->assertExactJson([
                'id'       => $id,
                'status'   => 'ready',
                'analysis' => self::FAKE_ANALYSIS,
                'context'  => [
                    'role'     => 'Backend Developer',
                    'stage'    => 'Technical test or assessment',
                    'feedback' => 'None',
                ],
            ]);
    }

    public function test_invalid_json_from_openai_stores_failure_message(): void
    {
        $this->fakeOpenAiContent('{"likely_reasons": "not an array"}');

        $id = $this->postJson('/api/wizard/submit', $this->validPayload())
            ->assertStatus(201)
            ->json('id');

        $this->assertDatabaseHas('submissions', [
            'public_id' => $id,
            'analysis'  => Submission::FAILURE_MESSAGE,
        ]);

        $this->getJson("/api/wizard/submission/{$id}")
            ->assertOk()
            ->assertJson([
                'status'   => 'message',
                'analysis' => Submission::FAILURE_MESSAGE,
            ]);
    }

    public function test_non_json_reply_from_openai_stores_failure_message(): void
    {
        $this->fakeOpenAiContent('Sorry, here is some markdown instead.');

        $id = $this->postJson('/api/wizard/submit', $this->validPayload())->json('id');

        $this->getJson("/api/wizard/submission/{$id}")
            ->assertJson(['status' => 'message', 'analysis' => Submission::FAILURE_MESSAGE]);
    }

    public function test_old_markdown_analysis_returns_legacy_status(): void
    {
        $submission = Submission::create($this->validPayload() + ['analysis' => self::LEGACY_MARKDOWN]);

        $this->getJson("/api/wizard/submission/{$submission->public_id}")
            ->assertOk()
            ->assertJson([
                'status'   => 'legacy',
                'analysis' => self::LEGACY_MARKDOWN,
            ]);
    }

    public function test_daily_limit_message_returns_message_status(): void
    {
        $submission = Submission::create($this->validPayload() + ['analysis' => Submission::DAILY_LIMIT_MESSAGE]);

        $this->getJson("/api/wizard/submission/{$submission->public_id}")
            ->assertJson(['status' => 'message', 'analysis' => Submission::DAILY_LIMIT_MESSAGE]);
    }

    public function test_context_never_includes_sensitive_fields(): void
    {
        $payload = $this->validPayload() + [
            'notes'              => 'They said my answers were too short.',
            'salary_discussed'   => 'yes',
            'currency'           => 'EUR',
            'period'             => 'yearly',
            'salary_type'        => 'gross',
            'amount'             => 55000,
            'job_description'    => 'We need a backend developer.',
            'overall_impression' => 'It felt rushed.',
        ];

        $id = $this->postJson('/api/wizard/submit', $payload)->json('id');

        $response = $this->getJson("/api/wizard/submission/{$id}")->assertOk();

        $this->assertSame(['role', 'stage', 'feedback'], array_keys($response->json('context')));

        $body = $response->getContent();
        foreach (['55000', 'EUR', 'too short', 'backend developer.', 'felt rushed'] as $sensitive) {
            $this->assertStringNotContainsString($sensitive, $body);
        }
        foreach (['notes', 'amount', 'currency', 'salary', 'cv', 'job_description', 'overall_impression'] as $key) {
            $this->assertArrayNotHasKey($key, $response->json());
            $this->assertArrayNotHasKey($key, $response->json('context'));
        }
    }

    public function test_get_submission_by_numeric_id_returns_404(): void
    {
        $this->postJson('/api/wizard/submit', $this->validPayload())->assertStatus(201);

        $numericId = Submission::firstOrFail()->id;

        $this->getJson("/api/wizard/submission/{$numericId}")->assertNotFound();
    }

    public function test_notes_longer_than_5000_characters_returns_422_without_calling_openai(): void
    {
        $payload = $this->validPayload() + ['notes' => str_repeat('a', 5001)];

        $this->postJson('/api/wizard/submit', $payload)
            ->assertStatus(422)
            ->assertJsonValidationErrors(['notes']);

        $this->assertDatabaseCount('submissions', 0);
        Http::assertNothingSent();
    }

    public static function oldLabelValues(): array
    {
        return [
            'country name'     => ['country', 'Greece'],
            'experience_level' => ['experience_level', 'Mid Level'],
            'stage'            => ['stage', 'Technical test or assessment'],
            'feedback'         => ['feedback', 'None'],
            'salary_discussed' => ['salary_discussed', 'No'],
            'period'           => ['period', 'Monthly'],
            'salary_type'      => ['salary_type', 'Gross'],
        ];
    }

    #[DataProvider('oldLabelValues')]
    public function test_submit_rejects_old_label_values_with_422(string $field, string $label): void
    {
        $this->postJson('/api/wizard/submit', [$field => $label] + $this->validPayload())
            ->assertStatus(422)
            ->assertJsonValidationErrors([$field]);

        $this->assertDatabaseCount('submissions', 0);
        Http::assertNothingSent();
    }

    public function test_submit_accepts_every_option_key_and_stores_it(): void
    {
        $payload = [
            'experience_level' => 'executive',
            'stage'            => 'offer',
            'feedback'         => 'positive',
            'salary_discussed' => 'yes',
            'currency'         => 'EUR',
            'period'           => 'monthly',
            'salary_type'      => 'net',
            'amount'           => 2500,
        ] + $this->validPayload();

        $id = $this->postJson('/api/wizard/submit', $payload)->assertStatus(201)->json('id');

        $this->assertDatabaseHas('submissions', [
            'public_id'        => $id,
            'country'          => 'GR',
            'experience_level' => 'executive',
            'stage'            => 'offer',
            'feedback'         => 'positive',
            'salary_discussed' => 'yes',
            'period'           => 'monthly',
            'salary_type'      => 'net',
        ]);
    }

    public function test_openai_prompt_uses_display_labels_not_keys(): void
    {
        $payload = [
            'salary_discussed' => 'yes',
            'currency'         => 'EUR',
            'period'           => 'yearly',
            'salary_type'      => 'gross',
            'amount'           => 55000,
        ] + $this->validPayload();

        $this->postJson('/api/wizard/submit', $payload)->assertStatus(201);

        $prompt = Http::recorded()[0][0]->data()['messages'][1]['content'];

        $this->assertStringContainsString('**Country:** Greece', $prompt);
        $this->assertStringContainsString('**Experience Level:** Mid Level', $prompt);
        $this->assertStringContainsString('**Hiring Stage Reached:** Technical test or assessment', $prompt);
        $this->assertStringContainsString('**Feedback Received:** None', $prompt);
        $this->assertStringContainsString('**Salary Discussed:** EUR 55000 Gross (Yearly)', $prompt);
    }

    public function test_context_shows_labels_and_keeps_unknown_old_values(): void
    {
        $submission = Submission::create([
            'stage'    => 'Technical Interview',
            'feedback' => 'negative',
        ] + $this->validPayload() + ['analysis' => self::LEGACY_MARKDOWN]);

        $this->getJson("/api/wizard/submission/{$submission->public_id}")
            ->assertOk()
            ->assertJsonPath('context.stage', 'Technical Interview')
            ->assertJsonPath('context.feedback', 'Negative');
    }

    private function dailyLimitKey(): string
    {
        return 'openai_calls:' . now()->format('Y-m-d');
    }

    public function test_51st_attempt_of_the_day_returns_limit_message_without_calling_openai(): void
    {
        // 50 attempts already made today (the per-IP throttle stops a test from making them for real).
        Cache::put($this->dailyLimitKey(), 50, now()->endOfDay());

        $id = $this->postJson('/api/wizard/submit', $this->validPayload())
            ->assertStatus(201)
            ->assertJson(['status' => 'message', 'analysis' => Submission::DAILY_LIMIT_MESSAGE])
            ->json('id');

        $this->assertDatabaseHas('submissions', ['public_id' => $id, 'analysis' => Submission::DAILY_LIMIT_MESSAGE]);
        Http::assertNothingSent();
    }

    public function test_failed_openai_call_still_counts_toward_the_daily_limit(): void
    {
        Cache::put($this->dailyLimitKey(), 49, now()->endOfDay());
        $this->fakeOpenAiContent('Sorry, here is some markdown instead.');

        // The 50th attempt calls OpenAI and fails...
        $this->postJson('/api/wizard/submit', $this->validPayload())
            ->assertStatus(201)
            ->assertJson(['status' => 'message', 'analysis' => Submission::FAILURE_MESSAGE]);

        Http::assertSentCount(1);
        $this->assertSame(50, Cache::get($this->dailyLimitKey()));

        // ...but still used the last slot: the 51st hits the limit without calling OpenAI.
        $this->postJson('/api/wizard/submit', $this->validPayload())
            ->assertStatus(201)
            ->assertJson(['status' => 'message', 'analysis' => Submission::DAILY_LIMIT_MESSAGE]);

        Http::assertSentCount(1);
    }

    public function test_sixth_submit_from_same_ip_within_an_hour_returns_429(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/wizard/submit', $this->validPayload())->assertStatus(201);
        }

        $this->postJson('/api/wizard/submit', $this->validPayload())->assertStatus(429);

        $this->assertDatabaseCount('submissions', 5);
    }
}
