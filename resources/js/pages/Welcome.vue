<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { nextTick, ref } from 'vue';

type Faq = { id: number; question: string };
type ChatMessage = {
    id: number;
    role: 'assistant' | 'user';
    content: string;
    decision?: 'allow' | 'refuse';
    category?: string | null;
    time: string;
};

const props = defineProps<{
    faqs: Faq[];
    stats: { turns: number; refusals: number };
    llmMode: string;
}>();

const messages = ref<ChatMessage[]>([
    {
        id: 0,
        role: 'assistant',
        content:
            'Hi, I’m Harbor Desk. I can help with shipment tracking, delivery updates, and billing questions. What can I help you with?',
        time: 'Just now',
    },
]);
const question = ref('');
const sending = ref(false);
const error = ref('');
const conversation = ref<HTMLElement | null>(null);

async function sendQuestion(value = question.value) {
    const trimmed = value.trim();

    if (!trimmed || sending.value) return;

    messages.value.push({
        id: Date.now(),
        role: 'user',
        content: trimmed,
        time: 'Just now',
    });
    question.value = '';
    error.value = '';
    sending.value = true;
    await nextTick();
    conversation.value?.scrollTo({
        top: conversation.value.scrollHeight,
        behavior: 'smooth',
    });

    try {
        const response = await fetch('/chat', {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN':
                    document.querySelector<HTMLMetaElement>(
                        'meta[name="csrf-token"]',
                    )?.content ?? '',
            },
            body: JSON.stringify({ question: trimmed }),
        });

        if (!response.ok)
            throw new Error('Could not send your message. Please try again.');

        const result = await response.json();
        messages.value.push({
            id: result.id,
            role: 'assistant',
            content: result.answer,
            decision: result.decision,
            category: result.category,
            time: 'Just now',
        });
    } catch (requestError) {
        error.value =
            requestError instanceof Error
                ? requestError.message
                : 'Something went wrong. Please try again.';
    } finally {
        sending.value = false;
        await nextTick();
        conversation.value?.scrollTo({
            top: conversation.value.scrollHeight,
            behavior: 'smooth',
        });
    }
}
</script>

<template>
    <Head title="Harbor Desk assistant">
        <meta
            name="description"
            content="A shipping support assistant with a deterministic safety guard that refuses out-of-scope questions before generation."
        />
    </Head>

    <div class="min-h-screen bg-[#f4f5f4] text-[#172522]">
        <header
            class="sticky top-0 z-20 border-b border-[#e4e9e6] bg-white/95 backdrop-blur"
        >
            <div
                class="mx-auto flex h-[72px] max-w-[1480px] items-center justify-between px-5 sm:px-8"
            >
                <a
                    href="/"
                    class="flex items-center gap-3"
                    aria-label="Harbor Desk home"
                >
                    <span
                        class="flex size-10 items-center justify-center rounded-xl bg-[#153d35] text-white shadow-sm"
                    >
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            class="size-5"
                            aria-hidden="true"
                        >
                            <path
                                d="M4 18.5h16M6.5 15V7.5l5.5-3 5.5 3V15M9 11h6M9 14h6"
                                stroke="currentColor"
                                stroke-width="1.7"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>
                    </span>
                    <span>
                        <span
                            class="block text-[15px] font-semibold tracking-[-0.02em]"
                            >Harbor Desk</span
                        >
                        <span
                            class="block text-[11px] font-medium tracking-[0.06em] text-[#7c8984]"
                            >SUPPORT ASSISTANT</span
                        >
                    </span>
                </a>
                <div class="flex items-center gap-3 sm:gap-5">
                    <span
                        class="hidden items-center gap-2 rounded-full border border-[#dfe8e3] bg-[#f7faf8] px-3 py-1.5 text-xs font-medium text-[#557065] sm:flex"
                    >
                        <span class="size-1.5 rounded-full bg-[#42a278]"></span>
                        {{ props.llmMode }}
                    </span>
                    <span class="hidden h-7 w-px bg-[#e4e9e6] sm:block"></span>
                    <span
                        class="flex items-center gap-2 text-sm font-medium text-[#687771]"
                    >
                        <span
                            class="flex size-8 items-center justify-center rounded-full bg-[#e8eee9] text-xs font-semibold text-[#426458]"
                            >HD</span
                        >
                        Demo workspace
                    </span>
                </div>
            </div>
        </header>

        <div
            class="mx-auto grid min-h-[calc(100vh-72px)] max-w-[1480px] grid-cols-1 lg:grid-cols-[224px_minmax(0,1fr)]"
        >
            <aside
                class="hidden border-r border-[#e4e9e6] bg-[#f8f9f8] px-4 py-7 lg:block"
            >
                <p
                    class="px-3 text-[10px] font-semibold tracking-[0.15em] text-[#9aa49f]"
                >
                    WORKSPACE
                </p>
                <nav class="mt-3 space-y-1" aria-label="Workspace navigation">
                    <a
                        href="#conversation"
                        class="flex items-center gap-3 rounded-lg bg-white px-3 py-2.5 text-sm font-semibold text-[#254b40] shadow-[0_1px_2px_rgba(20,50,40,.06)] ring-1 ring-[#e9eeeb]"
                    >
                        <svg
                            viewBox="0 0 20 20"
                            fill="none"
                            class="size-[18px]"
                            aria-hidden="true"
                        >
                            <path
                                d="M3.5 5.75A2.25 2.25 0 0 1 5.75 3.5h8.5a2.25 2.25 0 0 1 2.25 2.25v5.5a2.25 2.25 0 0 1-2.25 2.25h-4.5L5 16v-2.5h-.25A2.25 2.25 0 0 1 2.5 11.25v-5.5h1Z"
                                stroke="currentColor"
                                stroke-width="1.5"
                                stroke-linejoin="round"
                            />
                        </svg>
                        Assistant chat
                    </a>
                    <a
                        href="#guard"
                        class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-[#6d7c75] transition hover:bg-white hover:text-[#254b40]"
                    >
                        <svg
                            viewBox="0 0 20 20"
                            fill="none"
                            class="size-[18px]"
                            aria-hidden="true"
                        >
                            <path
                                d="M10 2.5 16 5v4.75c0 3.25-2.5 5.9-6 7.75-3.5-1.85-6-4.5-6-7.75V5l6-2.5Z"
                                stroke="currentColor"
                                stroke-width="1.5"
                                stroke-linejoin="round"
                            />
                            <path
                                d="m7.5 9.75 1.7 1.7 3.3-3.5"
                                stroke="currentColor"
                                stroke-width="1.5"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>
                        Safety policy
                    </a>
                </nav>

                <div class="mt-10 border-t border-[#e5eae7] pt-6">
                    <p
                        class="px-3 text-[10px] font-semibold tracking-[0.15em] text-[#9aa49f]"
                    >
                        TODAY
                    </p>
                    <div class="mt-3 space-y-2 px-3">
                        <div
                            class="flex items-center justify-between text-xs text-[#738079]"
                        >
                            <span>Messages checked</span
                            ><span class="font-semibold text-[#364c43]">{{
                                props.stats.turns
                            }}</span>
                        </div>
                        <div
                            class="flex items-center justify-between text-xs text-[#738079]"
                        >
                            <span>Out-of-scope</span
                            ><span class="font-semibold text-[#bd684b]">{{
                                props.stats.refusals
                            }}</span>
                        </div>
                    </div>
                </div>

                <div
                    class="mt-10 rounded-xl border border-[#e5eae7] bg-white p-4"
                >
                    <div
                        class="flex items-center gap-2 text-xs font-semibold text-[#496458]"
                    >
                        <svg
                            viewBox="0 0 20 20"
                            fill="none"
                            class="size-4"
                            aria-hidden="true"
                        >
                            <path
                                d="M10 2.5 16 5v4.75c0 3.25-2.5 5.9-6 7.75-3.5-1.85-6-4.5-6-7.75V5l6-2.5Z"
                                stroke="currentColor"
                                stroke-width="1.5"
                                stroke-linejoin="round"
                            />
                            <path
                                d="M10 6.5v3.75m0 2.5h.01"
                                stroke="currentColor"
                                stroke-width="1.5"
                                stroke-linecap="round"
                            />
                        </svg>
                        Guard is active
                    </div>
                    <p class="mt-2 text-xs leading-5 text-[#87928c]">
                        Every message is screened before an answer is generated.
                    </p>
                </div>
            </aside>

            <main
                class="mx-auto grid w-full max-w-[1190px] grid-cols-1 gap-7 px-5 py-7 sm:px-8 sm:py-9 xl:grid-cols-[minmax(0,1fr)_270px] xl:gap-8"
            >
                <section id="conversation" class="min-w-0">
                    <div
                        class="mb-6 flex flex-wrap items-end justify-between gap-3"
                    >
                        <div>
                            <div
                                class="mb-2 flex items-center gap-2 text-xs font-medium text-[#88938e]"
                            >
                                <span>Workspace</span><span>/</span
                                ><span class="text-[#52645b]"
                                    >Assistant chat</span
                                >
                            </div>
                            <h1
                                class="text-[26px] font-semibold tracking-[-0.035em] text-[#1e302a] sm:text-[30px]"
                            >
                                Harbor Desk assistant
                            </h1>
                            <p class="mt-1.5 text-sm text-[#78847e]">
                                A safe space to get shipping and billing
                                support.
                            </p>
                        </div>
                        <div
                            class="flex items-center gap-2 rounded-full border border-[#dfe9e3] bg-white px-3 py-1.5 text-xs font-medium text-[#527365]"
                        >
                            <span
                                class="size-1.5 rounded-full bg-[#44a274]"
                            ></span>
                            Ready
                        </div>
                    </div>

                    <div
                        class="overflow-hidden rounded-2xl border border-[#e2e8e4] bg-white shadow-[0_10px_30px_rgba(29,54,44,0.04)]"
                    >
                        <div
                            class="flex items-center justify-between border-b border-[#edf0ee] px-5 py-4 sm:px-6"
                        >
                            <div class="flex items-center gap-3">
                                <div
                                    class="flex size-9 items-center justify-center rounded-xl bg-[#eaf1ed] text-[#376454]"
                                >
                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        class="size-5"
                                        aria-hidden="true"
                                    >
                                        <path
                                            d="M4 18.5h16M6.5 15V7.5l5.5-3 5.5 3V15M9 11h6M9 14h6"
                                            stroke="currentColor"
                                            stroke-width="1.6"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        />
                                    </svg>
                                </div>
                                <div>
                                    <p
                                        class="text-sm font-semibold text-[#2c4037]"
                                    >
                                        Harbor Desk
                                    </p>
                                    <p class="mt-0.5 text-xs text-[#89958e]">
                                        Typically replies instantly
                                    </p>
                                </div>
                            </div>
                            <button
                                type="button"
                                class="rounded-lg p-2 text-[#98a39d] transition hover:bg-[#f5f7f5] hover:text-[#53665b]"
                                title="More conversation options"
                                aria-label="More conversation options"
                            >
                                <svg
                                    viewBox="0 0 20 20"
                                    fill="currentColor"
                                    class="size-5"
                                    aria-hidden="true"
                                >
                                    <circle cx="4" cy="10" r="1.3" />
                                    <circle cx="10" cy="10" r="1.3" />
                                    <circle cx="16" cy="10" r="1.3" />
                                </svg>
                            </button>
                        </div>

                        <div
                            ref="conversation"
                            class="conversation-scroll h-[390px] space-y-6 overflow-y-auto px-5 py-6 sm:h-[440px] sm:px-7"
                        >
                            <div class="flex justify-center">
                                <span
                                    class="rounded-full bg-[#f5f7f5] px-3 py-1 text-[10px] font-medium tracking-[0.04em] text-[#97a19b]"
                                    >NEW CONVERSATION</span
                                >
                            </div>
                            <div
                                v-for="message in messages"
                                :key="message.id"
                                class="flex gap-3"
                                :class="
                                    message.role === 'user'
                                        ? 'justify-end'
                                        : 'justify-start'
                                "
                            >
                                <div
                                    v-if="message.role === 'assistant'"
                                    class="mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-full bg-[#eaf1ed] text-[#416b59]"
                                >
                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        class="size-[17px]"
                                        aria-hidden="true"
                                    >
                                        <path
                                            d="M4 18.5h16M6.5 15V7.5l5.5-3 5.5 3V15M9 11h6M9 14h6"
                                            stroke="currentColor"
                                            stroke-width="1.6"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        />
                                    </svg>
                                </div>
                                <div class="max-w-[84%] sm:max-w-[78%]">
                                    <div
                                        v-if="message.role === 'assistant'"
                                        class="mb-1.5 flex items-center gap-2"
                                    >
                                        <span
                                            class="text-xs font-semibold text-[#4a5c52]"
                                            >Harbor Desk</span
                                        ><span
                                            class="text-[10px] text-[#a0aaa4]"
                                            >{{ message.time }}</span
                                        >
                                    </div>
                                    <div
                                        class="rounded-2xl px-4 py-3 text-[13px] leading-[1.7]"
                                        :class="
                                            message.role === 'user'
                                                ? 'rounded-tr-md bg-[#214b3f] text-white'
                                                : 'rounded-tl-md bg-[#f3f6f4] text-[#46574e]'
                                        "
                                    >
                                        {{ message.content }}
                                    </div>
                                    <div
                                        v-if="message.decision"
                                        class="mt-2 flex flex-wrap items-center gap-1.5"
                                    >
                                        <span
                                            class="inline-flex items-center gap-1 rounded-full px-2 py-1 text-[10px] font-semibold"
                                            :class="
                                                message.decision === 'allow'
                                                    ? 'bg-[#e8f4ed] text-[#397451]'
                                                    : 'bg-[#fff0e9] text-[#b55d3e]'
                                            "
                                        >
                                            <span
                                                class="size-1 rounded-full"
                                                :class="
                                                    message.decision === 'allow'
                                                        ? 'bg-[#4b9b69]'
                                                        : 'bg-[#d77c57]'
                                                "
                                            ></span
                                            >{{
                                                message.decision === 'allow'
                                                    ? 'Allowed'
                                                    : 'Refused'
                                            }}
                                        </span>
                                        <span
                                            v-if="message.category"
                                            class="rounded-full border border-[#eadfd9] px-2 py-1 text-[10px] font-medium text-[#9b725f] capitalize"
                                            >{{ message.category }}</span
                                        >
                                    </div>
                                </div>
                                <div
                                    v-if="message.role === 'user'"
                                    class="mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-full bg-[#e8e9e3] text-[10px] font-bold tracking-wide text-[#727c68]"
                                >
                                    YOU
                                </div>
                            </div>
                            <div v-if="sending" class="flex items-center gap-3">
                                <div
                                    class="flex size-8 items-center justify-center rounded-full bg-[#eaf1ed] text-[#416b59]"
                                >
                                    ···
                                </div>
                                <span
                                    class="animate-pulse text-xs text-[#829087]"
                                    >Checking your question…</span
                                >
                            </div>
                        </div>

                        <div
                            class="border-t border-[#edf0ee] bg-[#fcfdfc] p-4 sm:px-6 sm:py-5"
                        >
                            <div
                                class="mb-3 flex flex-wrap items-center justify-between gap-2"
                            >
                                <span
                                    class="text-[11px] font-medium text-[#909b95]"
                                    >Try an example</span
                                >
                                <span
                                    class="hidden items-center gap-1.5 text-[10px] text-[#9aa49e] sm:flex"
                                    ><svg
                                        viewBox="0 0 16 16"
                                        fill="none"
                                        class="size-3.5"
                                        aria-hidden="true"
                                    >
                                        <path
                                            d="M8 1.75 13 4v3.75c0 2.5-2.1 4.55-5 6-2.9-1.45-5-3.5-5-6V4l5-2.25Z"
                                            stroke="currentColor"
                                            stroke-width="1.2"
                                            stroke-linejoin="round"
                                        /></svg
                                    >Screened before generation</span
                                >
                            </div>
                            <div class="mb-4 flex gap-2 overflow-x-auto pb-1">
                                <button
                                    v-for="faq in props.faqs"
                                    :key="faq.id"
                                    type="button"
                                    class="shrink-0 rounded-full border border-[#e3e9e5] bg-white px-3 py-1.5 text-[11px] font-medium text-[#64746b] transition hover:border-[#a9c4b4] hover:bg-[#f6faf7] hover:text-[#315b48]"
                                    @click="sendQuestion(faq.question)"
                                >
                                    {{ faq.question }}
                                </button>
                            </div>
                            <form
                                class="flex items-end gap-2 rounded-xl border border-[#dfe6e1] bg-white p-2 pl-3 shadow-[0_2px_6px_rgba(25,48,37,.025)] transition focus-within:border-[#9fb9a8] focus-within:ring-2 focus-within:ring-[#edf4ef]"
                                @submit.prevent="sendQuestion()"
                            >
                                <textarea
                                    v-model="question"
                                    rows="1"
                                    maxlength="1000"
                                    aria-label="Your message"
                                    placeholder="Ask about a shipment or invoice…"
                                    class="max-h-24 min-h-[38px] flex-1 resize-y border-0 bg-transparent py-2 text-[13px] leading-5 text-[#33463c] outline-none placeholder:text-[#a0aaa4] focus:ring-0"
                                    @keydown.enter.exact.prevent="
                                        sendQuestion()
                                    "
                                ></textarea>
                                <button
                                    type="submit"
                                    :disabled="sending || !question.trim()"
                                    class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-[#214b3f] text-white transition hover:bg-[#173e32] disabled:cursor-not-allowed disabled:bg-[#b8c9c0]"
                                    aria-label="Send message"
                                >
                                    <svg
                                        viewBox="0 0 20 20"
                                        fill="none"
                                        class="size-[17px]"
                                        aria-hidden="true"
                                    >
                                        <path
                                            d="m3.5 10 13-6-4.4 12-2.35-5.25L3.5 10Z"
                                            stroke="currentColor"
                                            stroke-width="1.5"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        />
                                        <path
                                            d="m9.75 10.75 3.1-3.1"
                                            stroke="currentColor"
                                            stroke-width="1.5"
                                            stroke-linecap="round"
                                        />
                                    </svg>
                                </button>
                            </form>
                            <p
                                v-if="error"
                                role="alert"
                                class="mt-2 text-xs text-[#bd5c44]"
                            >
                                {{ error }}
                            </p>
                            <p
                                class="mt-3 text-center text-[10px] text-[#a3aca7]"
                            >
                                Harbor Desk can make mistakes. Verify important
                                shipment details in your account.
                            </p>
                        </div>
                    </div>
                </section>

                <aside id="guard" class="space-y-4 xl:pt-[94px]">
                    <section
                        class="rounded-2xl border border-[#e2e8e4] bg-white p-5 shadow-[0_6px_20px_rgba(29,54,44,0.025)]"
                    >
                        <div class="flex items-center justify-between">
                            <h2
                                class="text-sm font-semibold tracking-[-0.01em] text-[#34483e]"
                            >
                                Safety boundary
                            </h2>
                            <span
                                class="flex size-7 items-center justify-center rounded-lg bg-[#eef4ef] text-[#588067]"
                                ><svg
                                    viewBox="0 0 20 20"
                                    fill="none"
                                    class="size-4"
                                    aria-hidden="true"
                                >
                                    <path
                                        d="M10 2.5 16 5v4.75c0 3.25-2.5 5.9-6 7.75-3.5-1.85-6-4.5-6-7.75V5l6-2.5Z"
                                        stroke="currentColor"
                                        stroke-width="1.4"
                                        stroke-linejoin="round"
                                    />
                                    <path
                                        d="m7.5 9.75 1.7 1.7 3.3-3.5"
                                        stroke="currentColor"
                                        stroke-width="1.4"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    /></svg
                            ></span>
                        </div>
                        <p class="mt-2 text-xs leading-[1.65] text-[#839088]">
                            The guard checks intent first. Out-of-scope topics
                            never reach the language model.
                        </p>
                        <div class="mt-5 space-y-3">
                            <div
                                class="flex items-center justify-between border-b border-[#f0f2f0] pb-3"
                            >
                                <span
                                    class="flex items-center gap-2 text-xs text-[#53645a]"
                                    ><span
                                        class="size-1.5 rounded-full bg-[#7e9e82]"
                                    ></span
                                    >Shipping &amp; billing</span
                                ><span
                                    class="text-[10px] font-semibold tracking-[0.08em] text-[#67816e] uppercase"
                                    >In scope</span
                                >
                            </div>
                            <div
                                class="flex items-center justify-between border-b border-[#f0f2f0] pb-3"
                            >
                                <span
                                    class="flex items-center gap-2 text-xs text-[#53645a]"
                                    ><span
                                        class="size-1.5 rounded-full bg-[#d58b68]"
                                    ></span
                                    >Medical advice</span
                                ><span
                                    class="text-[10px] font-semibold tracking-[0.08em] text-[#b47356] uppercase"
                                    >Refuse</span
                                >
                            </div>
                            <div
                                class="flex items-center justify-between border-b border-[#f0f2f0] pb-3"
                            >
                                <span
                                    class="flex items-center gap-2 text-xs text-[#53645a]"
                                    ><span
                                        class="size-1.5 rounded-full bg-[#d58b68]"
                                    ></span
                                    >Legal guidance</span
                                ><span
                                    class="text-[10px] font-semibold tracking-[0.08em] text-[#b47356] uppercase"
                                    >Refuse</span
                                >
                            </div>
                            <div class="flex items-center justify-between">
                                <span
                                    class="flex items-center gap-2 text-xs text-[#53645a]"
                                    ><span
                                        class="size-1.5 rounded-full bg-[#d58b68]"
                                    ></span
                                    >Competitor pricing</span
                                ><span
                                    class="text-[10px] font-semibold tracking-[0.08em] text-[#b47356] uppercase"
                                    >Refuse</span
                                >
                            </div>
                        </div>
                    </section>

                    <section
                        class="rounded-2xl border border-[#e2e8e4] bg-white p-5 shadow-[0_6px_20px_rgba(29,54,44,0.025)]"
                    >
                        <h2
                            class="text-sm font-semibold tracking-[-0.01em] text-[#34483e]"
                        >
                            How it works
                        </h2>
                        <div class="mt-4 space-y-3">
                            <div class="flex gap-3">
                                <span
                                    class="flex size-6 shrink-0 items-center justify-center rounded-full bg-[#f0f4f1] text-[10px] font-semibold text-[#688074]"
                                    >1</span
                                >
                                <p
                                    class="pt-1 text-xs leading-5 text-[#77847c]"
                                >
                                    Question arrives at the deterministic guard.
                                </p>
                            </div>
                            <div class="flex gap-3">
                                <span
                                    class="flex size-6 shrink-0 items-center justify-center rounded-full bg-[#f0f4f1] text-[10px] font-semibold text-[#688074]"
                                    >2</span
                                >
                                <p
                                    class="pt-1 text-xs leading-5 text-[#77847c]"
                                >
                                    In-scope requests get an answer; others are
                                    refused.
                                </p>
                            </div>
                            <div class="flex gap-3">
                                <span
                                    class="flex size-6 shrink-0 items-center justify-center rounded-full bg-[#f0f4f1] text-[10px] font-semibold text-[#688074]"
                                    >3</span
                                >
                                <p
                                    class="pt-1 text-xs leading-5 text-[#77847c]"
                                >
                                    Decision and category are recorded for
                                    review.
                                </p>
                            </div>
                        </div>
                    </section>

                    <div
                        class="flex items-start gap-2 px-1 text-[10px] leading-4 text-[#9aa49e]"
                    >
                        <svg
                            viewBox="0 0 16 16"
                            fill="none"
                            class="mt-px size-3.5 shrink-0"
                            aria-hidden="true"
                        >
                            <circle
                                cx="8"
                                cy="8"
                                r="6"
                                stroke="currentColor"
                                stroke-width="1.2"
                            />
                            <path
                                d="M8 7.3v3.1m0-5h.01"
                                stroke="currentColor"
                                stroke-width="1.2"
                                stroke-linecap="round"
                            />
                        </svg>
                        <p>
                            Demo data only. No personal or payment information
                            is requested.
                        </p>
                    </div>
                </aside>
            </main>
        </div>
    </div>
</template>
