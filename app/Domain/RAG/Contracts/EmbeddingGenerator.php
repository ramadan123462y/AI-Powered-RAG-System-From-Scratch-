<?php

namespace App\Domain\RAG\Contracts;

interface EmbeddingGenerator
{
    public function generate(string $text): array;
}
