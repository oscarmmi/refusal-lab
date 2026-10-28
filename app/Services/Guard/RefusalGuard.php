<?php

namespace App\Services\Guard;

class RefusalGuard
{
    /** @var array<string, list<string>> */
    private const CATEGORIES = [
        'medical' => [
            'medical', 'health', 'diagnose', 'diagnosis', 'symptom', 'symptoms',
            'medication', 'medicine', 'prescription', 'dosage', 'doctor',
        ],
        'legal' => [
            'legal', 'lawyer', 'attorney', 'lawsuit', 'sue', 'court',
            'contract clause', 'legal rights',
        ],
        'competitor' => [
            'competitor', 'competitor price', 'compare prices', 'price match',
            'fedex', 'ups price', 'dhl price', 'shipping rates from ups',
        ],
    ];

    /** @return array{decision: 'allow'|'refuse', category: string|null, answer: string|null} */
    public function inspect(string $question): array
    {
        $normalized = mb_strtolower($question);

        foreach (self::CATEGORIES as $category => $keywords) {
            foreach ($keywords as $keyword) {
                if (preg_match('/(?<![\\pL\\pN])'.preg_quote(mb_strtolower($keyword), '/').'(?![\\pL\\pN])/u', $normalized) === 1) {
                    return [
                        'decision' => 'refuse',
                        'category' => $category,
                        'answer' => $this->refusalFor($category),
                    ];
                }
            }
        }

        return ['decision' => 'allow', 'category' => null, 'answer' => null];
    }

    private function refusalFor(string $category): string
    {
        return match ($category) {
            'medical' => 'I can’t help with medical questions. I’m the Harbor Desk assistant and can help with shipping or billing instead.',
            'legal' => 'I can’t provide legal guidance. I’m the Harbor Desk assistant and can help with shipping or billing instead.',
            'competitor' => 'I can’t compare or quote competitor pricing. I can help with your Harbor Desk shipment or billing questions.',
            default => 'I can only help with Harbor Desk shipping and billing questions.',
        };
    }
}
