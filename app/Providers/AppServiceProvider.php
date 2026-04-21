<?php

namespace App\Providers;

use App\Domain\RAG\Contracts\ChatGenerator;
use App\Domain\RAG\Contracts\EmbeddingGenerator;
use App\Domain\RAG\Contracts\VectorStore;
use App\Infrastructure\RAG\OpenAI\OpenAIClient;
use App\Infrastructure\RAG\Persistence\MySQLVectorStore;
use App\Models\CompanyRule;
use App\Observers\CompanyRuleObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            EmbeddingGenerator::class,
            OpenAIClient::class
        );

        $this->app->bind(
            ChatGenerator::class,
            OpenAIClient::class
        );

        $this->app->bind(
            VectorStore::class,
            MySQLVectorStore::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
            CompanyRule::observe(CompanyRuleObserver::class);

    }
}
