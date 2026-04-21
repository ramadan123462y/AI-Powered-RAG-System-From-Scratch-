<?php

namespace App\Application\RAG\DTO;

class AskQuestionDTO
{
    public function __construct(
        public string $question
    ) {}

    public function getQuestion(): string
    {

        return $this->question;
    }
}
