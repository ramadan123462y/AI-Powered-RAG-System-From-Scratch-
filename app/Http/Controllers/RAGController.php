<?php

namespace App\Http\Controllers;

use App\Application\RAG\DTO\AskQuestionDTO;
use App\Application\RAG\Services\AskQuestionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RAGController extends Controller
{
    /**
     * Display the HR policy assistant chat page.
     */
    public function index(): View
    {
        return view('rag.chat');
    }

    /**
     * Handle an employee's question via the RAG pipeline.
     *
     * Returns a JSON response with:
     *   - answer  : string   — the LLM-generated answer
     *   - sources : array    — retrieved chunks (optional, add to your DTO/service if needed)
     */
    public function ask(Request $request): JsonResponse
    {
        $request->validate([
            'question' => ['required', 'string', 'max:500'],
        ]);

        $dto = new AskQuestionDTO($request->question);

        $answer = app(AskQuestionService::class)
            ->handle($dto);



        return response()->json([
            'answer' => $answer,
        ]);
    }
}