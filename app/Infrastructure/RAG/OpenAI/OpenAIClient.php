<?php

namespace App\Infrastructure\RAG\OpenAI;

use App\Domain\RAG\Contracts\ChatGenerator;
use App\Domain\RAG\Contracts\EmbeddingGenerator;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OpenAIClient implements EmbeddingGenerator, ChatGenerator
{
    public function generate(string $text): array
    {

    $response=Http::withToken("")
            ->post('https://api.openai.com/v1/embeddings', [
                'model' => 'text-embedding-3-small',
                'input' => $text
            ])['data'][0]['embedding'];

            Log::info('open ai',[$response]);
        return $response;
            
    }

    public function ask(string $context, string $question): string
    {
        return Http::withToken("")
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o-mini',
                'messages' => [
                    ['role' => 'system', 'content' => $context],
                    ['role' => 'user', 'content' => $question]
                ]
            ])['choices'][0]['message']['content'];
    }
}
