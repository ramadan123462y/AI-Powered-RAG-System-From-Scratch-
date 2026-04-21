<?php

namespace App\Domain\RAG\Services;

class Similarity
{
    public function cosine(array $a, array $b): float
    {
        $dot = $normA = $normB = 0;

        foreach ($a as $i => $val) {
            $dot += $val * $b[$i];
            $normA += $val ** 2;
            $normB += $b[$i] ** 2;
        }

        return $dot / (sqrt($normA) * sqrt($normB));
    }
}
