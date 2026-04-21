<?php

namespace App\Http\Controllers;

use App\Models\CompanyRule;
use App\Models\RagEmbedding;
use Illuminate\Http\Request;

class CompanyRuleController extends Controller
{
    /**
     * Dashboard — list all rules with stats.
     */
    public function index()
    {
        $rules = CompanyRule::latest()->get();

        $stats = [
            'total'      => $rules->count(),
            'embeddings' => RagEmbedding::where('source_type', 'rule')->count(),
            'synced'     => RagEmbedding::where('source_type', 'rule')
                ->whereIn('source_id', $rules->pluck('id'))
                ->distinct('source_id')
                ->count('source_id'),
        ];

        return view('rules.index', compact('rules', 'stats'));
    }

    /**
     * Store a new rule.
     * Observer will trigger IngestRuleService automatically.
     */
    public function store(Request $request)
    {
        $request->validate([
            'content' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        CompanyRule::create([
            'content' => trim($request->content),
        ]);

        return redirect()->route('rules.index')
            ->with('success', 'Rule added and sent to the embedding pipeline.');
    }

    /**
     * Update an existing rule.
     * Observer will re-embed the updated content automatically.
     */
    public function update(Request $request, CompanyRule $rule)
    {
        $request->validate([
            'content' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        $rule->update([
            'content' => trim($request->content),
        ]);

        return redirect()->route('rules.index')
            ->with('success', 'Rule updated and re-embedded successfully.');
    }

    /**
     * Delete a rule.
     * Observer will remove the vector from the store automatically.
     */
    public function destroy(CompanyRule $rule)
    {
        $rule->delete();

        return redirect()->route('rules.index')
            ->with('success', 'Rule deleted and removed from the vector store.');
    }
}
