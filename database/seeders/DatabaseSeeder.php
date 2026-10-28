<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $faqs = [
            [
                'question' => 'How can I track my package?',
                'answer' => 'Open the Shipments page in Harbor Desk and select your tracking number to see the latest scan and estimated delivery date.',
                'keywords' => ['track', 'tracking', 'package', 'shipment', 'status'],
            ],
            [
                'question' => 'When will my shipment arrive?',
                'answer' => 'Most Harbor Desk shipments arrive within 3–5 business days. Your shipment page shows the current estimate and any carrier updates.',
                'keywords' => ['delivery', 'arrive', 'arrival', 'when', 'days', 'shipping'],
            ],
            [
                'question' => 'How do I pay or find an invoice?',
                'answer' => 'Visit Billing → Invoices in Harbor Desk to review an invoice, download a copy, or pay an outstanding balance.',
                'keywords' => ['invoice', 'billing', 'bill', 'pay', 'payment', 'balance'],
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::query()->updateOrCreate(['question' => $faq['question']], $faq);
        }
    }
}
