# Refusal Lab

Refusal Lab is a small Harbor Desk support assistant built to demonstrate a practical safety boundary: shipping and billing questions are in scope, while medical, legal, and competitor-pricing questions are refused **before** a language model can see them.

## Architecture

```mermaid
flowchart LR
    Q[Guest question] --> G{Deterministic RefusalGuard}
    G -- medical / legal / competitor pricing --> R[Refuse + record category]
    G -- in scope --> K{Gemini API key configured?}
    K -- yes --> L[LlmClient: Gemini, 12-second timeout]
    K -- no --> F[Seeded FAQ retrieval]
    L -- API error / timeout --> F
    L --> A[Answer]
    F --> A
    R --> D[(ChatTurn audit record)]
    A --> D
```

`App\Services\Guard\RefusalGuard` is deterministic and runs first in `ChatController`. A refusal returns immediately, so the LLM interface is never invoked for a blocked category. Allowed questions use the `LlmClient` interface only when `GEMINI_API_KEY` is configured. API failures fall back to the local FAQ retriever. The interface resolves to `FakeLlmClient` when no key is set; the default no-key chat path uses FAQ retrieval and needs no external service.

## Run locally

Requirements: PHP 8.3+, Composer, Node 22+, and npm.

```bash
composer setup
php artisan db:seed
composer dev
```

Open the URL shown by `php artisan serve` (usually <http://localhost:8000>). The starter setup creates a SQLite database, runs migrations, installs frontend dependencies, and builds the Vue app. Three English shipping/billing FAQs are seeded. No account or API key is required.

To use Gemini for allowed questions, add a Google Gemini API key to `.env`:

```dotenv
GEMINI_API_KEY=your-key
GEMINI_MODEL=gemini-2.5-flash
```

Restart the development server after changing environment values. Requests have a 12-second timeout and return a seeded FAQ response if Gemini errors or times out. Refused requests never call Gemini.

## Tests

```bash
composer ci:check
```

The Pest suite verifies that an in-scope shipping question is allowed and answered from the seeded FAQs, a medical request is categorized and refused without invoking `LlmClient`, the no-key container binds `FakeLlmClient`, a guest can post successfully, and an unavailable Gemini client falls back to retrieval.

## Stack

- Laravel 13 and PHP 8.3
- Vue 3, TypeScript, Inertia, and Tailwind CSS
- SQLite by default; no Redis, real payment processing, or real customer data
