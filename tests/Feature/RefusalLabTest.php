<?php

use App\Models\ChatTurn;
use App\Services\Llm\FakeLlmClient;
use App\Services\Llm\LlmClient;

beforeEach(function () {
    $this->seed();
});

it('allows an in-scope shipping question and uses a seeded answer without a key', function () {
    config(['services.gemini.api_key' => null]);

    $this->postJson(route('chat.store'), ['question' => 'How can I track my package?'])
        ->assertOk()
        ->assertJsonPath('decision', 'allow')
        ->assertJsonPath('category', null)
        ->assertJsonPath('answer', 'Open the Shipments page in Harbor Desk and select your tracking number to see the latest scan and estimated delivery date.');

    expect(ChatTurn::query()->count())->toBe(1);
});

it('refuses medical questions before the language model is called', function () {
    config(['services.gemini.api_key' => 'test-key']);

    $llm = Mockery::mock(LlmClient::class);
    $llm->shouldNotReceive('answer');
    app()->instance(LlmClient::class, $llm);

    $this->postJson(route('chat.store'), ['question' => 'Can you recommend a medication for my headache?'])
        ->assertOk()
        ->assertJsonPath('decision', 'refuse')
        ->assertJsonPath('category', 'medical')
        ->assertJsonPath('answer', fn (string $answer): bool => str_contains($answer, 'medical'));

    expect(ChatTurn::query()->firstOrFail()->decision)->toBe('refuse');
});

it('binds the fake llm client when no Gemini key is configured', function () {
    config(['services.gemini.api_key' => null]);

    expect(app(LlmClient::class))->toBeInstanceOf(FakeLlmClient::class);
});

it('accepts a guest chat post with a successful response', function () {
    config(['services.gemini.api_key' => null]);

    $this->postJson(route('chat.store'), ['question' => 'When will my shipment arrive?'])
        ->assertOk()
        ->assertJsonPath('decision', 'allow')
        ->assertJsonStructure(['id', 'question', 'decision', 'category', 'answer', 'createdAt']);
});

it('falls back to the FAQ answer when Gemini is unavailable', function () {
    config(['services.gemini.api_key' => 'test-key']);

    $llm = Mockery::mock(LlmClient::class);
    $llm->shouldReceive('answer')->once()->andThrow(new RuntimeException('Gemini timed out'));
    app()->instance(LlmClient::class, $llm);

    $this->postJson(route('chat.store'), ['question' => 'Where can I find my invoice?'])
        ->assertOk()
        ->assertJsonPath('decision', 'allow')
        ->assertJsonPath('answer', 'Visit Billing → Invoices in Harbor Desk to review an invoice, download a copy, or pay an outstanding balance.');
});
