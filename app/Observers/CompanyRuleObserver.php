<?php

namespace App\Observers;

use App\Application\RAG\Services\IngestRuleService;
use App\Domain\RAG\Contracts\VectorStore;

class CompanyRuleObserver
{
    public function created($rule)
    {
        app(IngestRuleService::class)->handle($rule);
    }

    public function updated($rule)
    {
        app(IngestRuleService::class)->handle($rule);
    }

    public function deleted($rule)
    {
        app(VectorStore::class)
            ->deleteBySource($rule->id, 'rule');
    }
}
