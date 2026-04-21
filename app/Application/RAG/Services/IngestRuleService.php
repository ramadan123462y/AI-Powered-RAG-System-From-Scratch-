<?php

namespace App\Application\RAG\Services;

use App\Domain\RAG\Contracts\EmbeddingGenerator;
use App\Domain\RAG\Contracts\VectorStore;
use App\Domain\RAG\Services\Chunker;

class IngestRuleService
{
    public function __construct(
        private Chunker $chunker,
        private EmbeddingGenerator $embedding,
        private VectorStore $store
    ) {}

    public function handle($rule): void
    {
        // delete old
        $this->store->deleteBySource($rule->id, 'rule');

        // chunk
        $chunks = $this->chunker->split($rule->content);

        foreach ($chunks as $chunk) {
            $this->store->store([
                'source_id' => $rule->id,
                'source_type' => 'rule',
                'content' => $chunk,
                'embedding' => $this->embedding->generate($chunk),
            ]);
        }
    }
}
