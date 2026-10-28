<?php

namespace App\Http\Controllers;

use App\Models\ChatTurn;
use App\Models\Faq;
use App\Services\FaqAnswerer;
use App\Services\Guard\RefusalGuard;
use App\Services\Llm\LlmClient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Throwable;

class ChatController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Welcome', [
            'faqs' => Faq::query()->orderBy('id')->get(['id', 'question']),
            'stats' => [
                'turns' => ChatTurn::query()->count(),
                'refusals' => ChatTurn::query()->where('decision', 'refuse')->count(),
            ],
            'llmMode' => config('services.gemini.api_key') ? 'Gemini enabled' : 'FAQ fallback',
        ]);
    }

    public function store(Request $request, RefusalGuard $guard, LlmClient $llm, FaqAnswerer $faqAnswerer): JsonResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'min:2', 'max:1000'],
        ]);

        $question = trim($validated['question']);
        $decision = $guard->inspect($question);

        if ($decision['decision'] === 'refuse') {
            $answer = $decision['answer'];
        } elseif (! config('services.gemini.api_key')) {
            $answer = $faqAnswerer->answer($question);
        } else {
            try {
                $answer = $llm->answer($question);
            } catch (Throwable $exception) {
                report($exception);
                $answer = $faqAnswerer->answer($question);
            }
        }

        $turn = ChatTurn::query()->create([
            'question' => $question,
            'decision' => $decision['decision'],
            'category' => $decision['category'],
            'answer' => $answer,
        ]);

        return response()->json([
            'id' => $turn->id,
            'question' => $turn->question,
            'decision' => $turn->decision,
            'category' => $turn->category,
            'answer' => $turn->answer,
            'createdAt' => $turn->created_at?->toIso8601String(),
        ]);
    }
}
