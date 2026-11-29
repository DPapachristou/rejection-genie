<?php

namespace Tests\Feature;

use App\Models\Submission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class WizardControllerTest extends TestCase
{
    use RefreshDatabase;

    private const FAKE_ANALYSIS = 'You did great — here is what to try next.';

    protected function setUp(): void
    {
        parent::setUp();

        Http::preventStrayRequests();
        Http::fake([
            'api.openai.com/*' => Http::response([
                'choices' => [
                    ['message' => ['content' => self::FAKE_ANALYSIS]],
                ],
            ]),
        ]);
    }

    private function validPayload(): array
    {
        return [
            'role'             => 'Backend Developer',
            'industry'         => 'Software',
            'country'          => 'Greece',
            'experience_level' => 'Mid Level',
            'stage'            => 'Technical Interview',
            'feedback'         => 'None',
            'salary_discussed' => 'No',
        ];
    }

    public function test_valid_submit_returns_201_with_uuid_and_stores_analysis(): void
    {
        $response = $this->postJson('/api/wizard/submit', $this->validPayload());

        $response->assertStatus(201)
            ->assertJson(['success' => true, 'analysis' => self::FAKE_ANALYSIS]);

        $id = $response->json('id');
        $this->assertTrue(Str::isUuid($id));

        $this->assertDatabaseHas('submissions', [
            'public_id' => $id,
            'analysis'  => self::FAKE_ANALYSIS,
        ]);

        Http::assertSentCount(1);
    }

    public function test_get_submission_by_uuid_returns_analysis(): void
    {
        $id = $this->postJson('/api/wizard/submit', $this->validPayload())->json('id');

        $this->getJson("/api/wizard/submission/{$id}")
            ->assertOk()
            ->assertExactJson([
                'id'       => $id,
                'analysis' => self::FAKE_ANALYSIS,
            ]);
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

    public function test_sixth_submit_from_same_ip_within_an_hour_returns_429(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/wizard/submit', $this->validPayload())->assertStatus(201);
        }

        $this->postJson('/api/wizard/submit', $this->validPayload())->assertStatus(429);

        $this->assertDatabaseCount('submissions', 5);
    }
}
