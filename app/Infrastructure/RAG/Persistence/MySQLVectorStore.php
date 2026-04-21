<?php

namespace App\Infrastructure\RAG\Persistence;

use App\Domain\RAG\Contracts\VectorStore;
use App\Models\RagEmbedding;


class MySQLVectorStore implements VectorStore
{
    public function store(array $data): void
    {
        RagEmbedding::create($data);
    }

    public function deleteBySource(int $id, string $type): void
    {
        RagEmbedding::where('source_id', $id)
            ->where('source_type', $type)
            ->delete();
    }

    public function all(): array
    {
        return RagEmbedding::all()->toArray();
    }
}
