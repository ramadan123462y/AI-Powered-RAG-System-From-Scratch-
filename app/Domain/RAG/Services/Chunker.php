<?php

namespace App\Domain\RAG\Services;

class Chunker
{
    public function split(string $text, int $size = 500): array
    {
        return str_split($text, $size);
    }
}
