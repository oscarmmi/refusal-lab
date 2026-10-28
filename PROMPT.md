Build Refusal Lab in THIS folder: C:\xampp\htdocs\refusal-lab

A recruiter-ready demo: a Harbor Desk assistant that answers in-scope shipping/billing questions and refuses medical, legal, and competitor-price asks.

Laravel 13 + Vue 3 starter kit is already here if present. Reuse it. Do not create a second app inside NewPortfolio.

## Must satisfy

- Models: `ChatTurn` (question, decision allow|refuse, category nullable, answer).
- Deterministic `App\Services\Guard\RefusalGuard` first (keyword categories: medical, legal, competitor). Allowed questions may use optional LLM. Timeout 12s. Never 500. Refused questions must not call the LLM.
- `App\Services\Llm\LlmClient` with `FakeLlmClient` in tests and when no `GEMINI_API_KEY`. Optional Gemini when key is set.
- Seed 3 allowed FAQs. UI: chat, badge allow/refuse, category chip.
- Pest: a shipping question is allowed; a medical question is refuse/medical and LLM is not called; FakeLlm bound; guest POST 200.
- README mermaid: Question → guard → answer or refuse. How to run without API key.

## GitHub

- git config user.name "Oscar Munoz" / user.email "oscarxxi@gmail.com"
- Commit: feat: add refusal lab
- Public https://github.com/oscarmmi/refusal-lab
- gh repo edit --description "Refuse out-of-scope Harbor Desk questions before an LLM answers (Laravel + Vue)." --add-topic laravel --add-topic vue --add-topic ai --add-topic php --add-topic security
- Stop. Print the URL.

No Impeccable. No Redis. No real PHI.
