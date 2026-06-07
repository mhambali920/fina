<?php

namespace App\Ai\Agents;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Attributes\Provider;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Contracts\HasStructuredOutput;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Enums\Lab;
use Laravel\Ai\Messages\Message;
use Laravel\Ai\Promptable;
use Stringable;

#[Provider(Lab::Gemini)]
class TransactionExtractor implements Agent, Conversational, HasStructuredOutput, HasTools
{
    use Promptable;

    /**
     * Get the instructions that the agent should follow.
     */
    public function instructions(): Stringable|string
    {
        return "You are a financial data expert. Extract transaction information from the given text or image. Don't make assumptions if the information is not available.";
    }

    /**
     * Get the list of messages comprising the conversation so far.
     *
     * @return Message[]
     */
    public function messages(): iterable
    {
        return [];
    }

    /**
     * Get the tools available to the agent.
     *
     * @return Tool[]
     */
    public function tools(): iterable
    {
        return [];
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'type' => $schema->string()->enum(['income', 'expense']),
            'amount' => $schema->number()->description('Nominal angka murni, misal: 150000'),
            'transaction_date' => $schema->string()->description('Format YYYY-MM-DD'),
            'title' => $schema->string()->description('Nama entitas atau ringkasan transaksi'),
            'merchant_name' => $schema->string()->nullable()->description('Nama toko atau penerima pembayaran jika tersedia'),
            'category' => $schema->string()->nullable()->description('Kategori finansial singkat, misal: utilities, groceries, dining, salary'),
            'payment_method' => $schema->string()->nullable()->description('Metode pembayaran jika tersedia'),
            'ai_metadata' => $schema->object([
                'confidence_score' => $schema->number()->description('Nilai desimal 0.1 hingga 1.0'),
                'ai_suggested_category' => $schema->string(),
                'raw_ocr_text' => $schema->string()->nullable(),
            ]),
        ];
    }
}
