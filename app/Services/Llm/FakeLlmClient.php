<?php

namespace App\Services\Llm;

class FakeLlmClient implements LlmClient
{
    public function answer(string $question): string
    {
        return 'This is a local demo response. For precise details, check your Harbor Desk shipment or billing record.';
    }
}
