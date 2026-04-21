<?php

namespace App\Domain\RAG\Contracts;

interface ChatGenerator
{
    public function ask(string $context, string $question): string;
}
