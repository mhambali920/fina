<?php

namespace App\Http\Controllers;

use App\Ai\Agents\TransactionExtractor;
use App\Enums\AiExtractionSource;
use App\Http\Requests\ExtractTransactionRequest;
use App\Models\TransactionAiExtraction;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Arr;
use Inertia\Inertia;
use Inertia\Response;
use Laravel\Ai\Enums\Lab;

class TransactionController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('transactions/form', [
            'initialData' => null,
        ]);
    }

    public function extractAi(ExtractTransactionRequest $request): Response
    {
        $agent = TransactionExtractor::make();
        $prompt = $request->hasFile('attachment')
            ? 'Ekstrak detail finansial dari struk belanja ini.'
            : $request->string('content')->toString();

        if ($request->hasFile('attachment')) {
            $response = $agent->prompt(
                prompt: $prompt,
                attachments: [
                    $request->file('attachment'),
                ]
            );
        } else {
            $response = $agent->prompt($prompt);
        }

        $payload = $response instanceof Arrayable ? $response->toArray() : [];

        TransactionAiExtraction::query()->create([
            'user_id' => $request->user()->id,
            'source' => $request->hasFile('attachment') ? AiExtractionSource::Receipt : AiExtractionSource::Text,
            'provider' => Lab::Gemini->value,
            'prompt' => $prompt,
            'original_content' => $request->input('content'),
            'extracted_payload' => $payload,
            'normalized_payload' => Arr::whereNotNull([
                'type' => data_get($payload, 'type'),
                'amount' => data_get($payload, 'amount'),
                'occurred_on' => data_get($payload, 'transaction_date'),
                'title' => data_get($payload, 'title'),
                'merchant_name' => data_get($payload, 'merchant_name'),
                'category' => data_get($payload, 'category', data_get($payload, 'ai_metadata.ai_suggested_category')),
                'payment_method' => data_get($payload, 'payment_method'),
            ]),
            'confidence_score' => data_get($payload, 'ai_metadata.confidence_score'),
            'raw_ocr_text' => data_get($payload, 'ai_metadata.raw_ocr_text'),
        ]);

        return Inertia::render('transactions/form', [
            'initialData' => $response,
        ]);
    }
}
