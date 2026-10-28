<?php

namespace App\Services;

use App\Models\Faq;

class FaqAnswerer
{
    public function answer(string $question): string
    {
        $normalized = mb_strtolower($question);
        $bestScore = 0;
        $bestAnswer = null;

        foreach (Faq::query()->get() as $faq) {
            $terms = array_merge($faq->keywords, preg_split('/\W+/', mb_strtolower($faq->question)) ?: []);
            $terms = array_unique(array_filter($terms, fn (string $term): bool => mb_strlen($term) > 2));
            $score = 0;

            foreach ($terms as $term) {
                if (str_contains($normalized, $term)) {
                    $score++;
                }
            }

            if ($score > $bestScore) {
                $bestScore = $score;
                $bestAnswer = $faq->answer;
            }
        }

        return $bestAnswer ?? 'I can help with Harbor Desk shipping and billing. Try asking about tracking a package, delivery times, or invoice payments.';
    }
}
