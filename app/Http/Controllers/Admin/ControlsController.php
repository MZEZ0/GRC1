<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ComplianceRequirement;
use App\Models\Controls;
use App\Models\Policies;
use App\Models\Risks;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class ControlsController extends Controller
{
    public function __construct(private readonly AuditLogger $auditLogger)
    {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $controls = QueryBuilder::for(Controls::query()->with(['policy', 'owner', 'risks', 'requirements']))
            ->allowedFilters([
                AllowedFilter::partial('title'),
                AllowedFilter::exact('status'),
            ])
            ->allowedSorts(['title', 'status', 'created_at'])
            ->defaultSort('title')
            ->paginate(10)
            ->appends($request->query());

        if ($request->ajax()) {
            return view('admin.controls.partials.table', compact('controls'))->render();
        }

        return view('admin.controls.index', compact('controls'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $policies = Policies::select('id', 'title')->orderBy('title')->get();
        $requirements = ComplianceRequirement::select('id', 'title')->orderBy('title')->get();
        $risks = Risks::select('id', 'title')->orderBy('title')->get();

        return view('admin.controls.create', compact('policies', 'requirements', 'risks'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'policy_id' => ['nullable', 'exists:policies,id'],
            'status' => ['required', Rule::in(['implemented', 'inactive', 'under_review'])],
            'requirement_ids' => ['nullable', 'array'],
            'requirement_ids.*' => ['exists:compliance_requirements,id'],
            'risk_ids' => ['nullable', 'array'],
            'risk_ids.*' => ['exists:risks,id'],
        ]);

        $control = Controls::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'policy_id' => $validated['policy_id'] ?? null,
            'status' => $validated['status'],
            'owner_id' => Auth::id(),
        ]);

        if (! empty($validated['requirement_ids'])) {
            $syncData = collect($validated['requirement_ids'])
                ->mapWithKeys(fn ($id) => [$id => ['coverage' => 'in_progress']])
                ->toArray();
            $control->requirements()->sync($syncData);
        }

        if (! empty($validated['risk_ids'])) {
            $control->risks()->sync($validated['risk_ids']);
        }

        $this->auditLogger->log('created', 'Controls', [
            'control_id' => $control->id,
            'title' => $control->title,
            'status' => $control->status,
        ]);

        return redirect()->route('admin.controls.show', $control)
            ->with('success', 'Control created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Controls $control)
    {
        $control->load(['requirements.framework', 'risks', 'policy']);

        return view('admin.controls.show', compact('control'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Controls $control)
    {
        $policies = Policies::select('id', 'title')->orderBy('title')->get();
        $requirements = ComplianceRequirement::select('id', 'title')->orderBy('title')->get();
        $risks = Risks::select('id', 'title')->orderBy('title')->get();
        $control->load(['requirements', 'risks']);

        return view('admin.controls.edit', compact('control', 'policies', 'requirements', 'risks'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Controls $control)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'policy_id' => ['nullable', 'exists:policies,id'],
            'status' => ['required', Rule::in(['implemented', 'inactive', 'under_review'])],
            'requirement_ids' => ['nullable', 'array'],
            'requirement_ids.*' => ['exists:compliance_requirements,id'],
            'risk_ids' => ['nullable', 'array'],
            'risk_ids.*' => ['exists:risks,id'],
        ]);

        $control->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'policy_id' => $validated['policy_id'] ?? null,
            'status' => $validated['status'],
        ]);

        $requirementSync = collect($validated['requirement_ids'] ?? [])
            ->mapWithKeys(fn ($id) => [$id => ['coverage' => 'in_progress']])
            ->toArray();

        $control->requirements()->sync($requirementSync);
        $control->risks()->sync($validated['risk_ids'] ?? []);

        $this->auditLogger->log('updated', 'Controls', [
            'control_id' => $control->id,
            'title' => $control->title,
            'status' => $control->status,
        ]);

        return redirect()->route('admin.controls.show', $control)
            ->with('success', 'Control updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Controls $control)
    {
        $control->requirements()->detach();
        $control->risks()->detach();
        $control->delete();

        $this->auditLogger->log('deleted', 'Controls', [
            'control_id' => $control->id,
            'title' => $control->title,
        ]);

        return redirect()->route('admin.controls.index')
            ->with('success', 'Control deleted successfully.');
    }
}
