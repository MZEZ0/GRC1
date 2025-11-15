<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Risks;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class RisksController extends Controller
{
    public function __construct(private readonly AuditLogger $auditLogger)
    {
    }

    /**
     * Display a listing of risks.
     */
    public function index(Request $request)
    {
        $risks = QueryBuilder::for(Risks::query()->with('owner'))
            ->allowedFilters([
                AllowedFilter::partial('title'),
                AllowedFilter::exact('category'),
                AllowedFilter::exact('severity'),
                AllowedFilter::exact('status'),
            ])
            ->allowedSorts(['title', 'risk_score', 'severity', 'status', 'created_at'])
            ->defaultSort('-created_at')
            ->paginate(10)
            ->appends($request->query());

        if ($request->ajax()) {
            return view('admin.risks.partials.table', compact('risks'))->render();
        }

        return view('admin.risks.index', compact('risks'));
    }

    /**
     * Show the form for creating a new risk.
     */
    public function create()
    {
        return view('admin.risks.create');
    }

    /**
     * Store a newly created risk in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category' => ['required', Rule::in(['Operational', 'Financial', 'IT', 'Strategic', 'Compliance'])],
            'likelihood' => ['required', 'integer', 'between:1,5'],
            'impact' => ['required', 'integer', 'between:1,5'],
            'mitigation_plan' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['open', 'mitigating', 'closed'])],
            'treatment_due_at' => ['nullable', 'date'],
        ]);

        $validated['owner_id'] = $request->input('owner_id') ?: Auth::id();

        $risk = Risks::create($validated);

        $this->auditLogger->log('created', 'Risks', [
            'risk_id' => $risk->id,
            'title' => $risk->title,
            'severity' => $risk->severity,
        ]);

        return redirect()->route('admin.risks.show', $risk)
            ->with('success', 'Risk created successfully.');
    }

    /**
     * Display the specified risk.
     */
    public function show(Risks $risk)
    {
        $risk->load(['mitigations', 'controls', 'owner']);

        return view('admin.risks.show', compact('risk'));
    }

    /**
     * Show the form for editing the specified risk.
     */
    public function edit(Risks $risk)
    {
        return view('admin.risks.edit', compact('risk'));
    }

    /**
     * Update the specified risk in storage.
     */
    public function update(Request $request, Risks $risk)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category' => ['required', Rule::in(['Operational', 'Financial', 'IT', 'Strategic', 'Compliance'])],
            'likelihood' => ['required', 'integer', 'between:1,5'],
            'impact' => ['required', 'integer', 'between:1,5'],
            'mitigation_plan' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['open', 'mitigating', 'closed'])],
            'treatment_due_at' => ['nullable', 'date'],
        ]);

        $validated['owner_id'] = $request->input('owner_id') ?: $risk->owner_id;

        $risk->update($validated);

        $this->auditLogger->log('updated', 'Risks', [
            'risk_id' => $risk->id,
            'title' => $risk->title,
            'status' => $risk->status,
        ]);

        if ($validated['status'] === 'closed' && ! $risk->closed_at) {
            $risk->update(['closed_at' => now()]);
        }

        return redirect()->route('admin.risks.show', $risk)
            ->with('success', 'Risk updated successfully.');
    }

    /**
     * Remove the specified risk from storage.
     */
    public function destroy(Risks $risk)
    {
        $risk->delete();

        $this->auditLogger->log('deleted', 'Risks', [
            'risk_id' => $risk->id,
            'title' => $risk->title,
        ]);

        return redirect()->route('admin.risks.index')
            ->with('success', 'Risk deleted successfully.');
    }
}
