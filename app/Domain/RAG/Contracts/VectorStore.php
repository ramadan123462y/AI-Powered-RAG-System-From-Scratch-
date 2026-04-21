<?php

namespace App\Domain\RAG\Contracts;

interface VectorStore
{
    public function store(array $data): void;

    public function deleteBySource(int $id, string $type): void;

    public function all(): array;
}
