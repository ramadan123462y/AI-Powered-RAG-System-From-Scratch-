<?php

namespace App\Application\RAG\Services;

use App\Application\RAG\DTO\AskQuestionDTO;
use App\Domain\RAG\Contracts\ChatGenerator;
use App\Domain\RAG\Contracts\EmbeddingGenerator;
use App\Domain\RAG\Contracts\VectorStore;
use App\Domain\RAG\Services\Similarity;

class AskQuestionService
{
    public function __construct(
        private EmbeddingGenerator $embedding,
        private VectorStore $store,
        private ChatGenerator $chat,
        private Similarity $similarity
    ) {}

    public function handle(AskQuestionDTO $dto): string
    {
        // 1. embedding
        $qEmbedding = $this->embedding->generate($dto->getQuestion());

        // 2. get all chunks
        $rows = $this->store->all();

        $scored = [];

        foreach ($rows as $row) {
            $score = $this->similarity->cosine(
                $qEmbedding,
                $row['embedding']
            );

            $scored[] = [
                'content' => $row['content'],
                'score' => $score
            ];
        }

        // 3. sort
        usort($scored, fn($a, $b) => $b['score'] <=> $a['score']);

        // 4. top 3
        $top = array_slice($scored, 0, 3);

        $context = implode("\n", array_column($top, 'content'));

        // 5. ask AI
        return $this->chat->ask($context, $dto->getQuestion());
    }
}
