<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ComplianceFrameworks;
use App\Models\ComplianceRequirement;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class ComplianceRequirementController extends Controller
{
    public function __construct(private readonly AuditLogger $auditLogger)
    {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $requirements = QueryBuilder::for(ComplianceRequirement::query()->with('framework'))
            ->allowedFilters([
                AllowedFilter::partial('title'),
                AllowedFilter::exact('category'),
                AllowedFilter::exact('status'),
            ])
            ->allowedSorts(['title', 'priority', 'status', 'created_at'])
            ->defaultSort('title')
            ->paginate(12)
            ->appends($request->query());

        return view('admin.requirements.index', compact('requirements'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $frameworks = ComplianceFrameworks::select('id', 'name')->orderBy('name')->get();

        return view('admin.requirements.create', compact('frameworks'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'framework_id'   => ['required', 'exists:compliance_frameworks,id'],
            'reference_code' => ['nullable', 'string', 'max:100'],
            'title'          => ['required', 'string', 'max:255'],
            'description'    => ['nullable', 'string'],
            'category'       => ['nullable', Rule::in(['Legal', 'Technical', 'Organizational', 'Operational', 'Privacy', 'Security'])],
            'status'         => ['required', Rule::in(['active', 'retired', 'pending'])],
            'priority'       => ['nullable', 'integer', 'min:1'],
            'guidance'       => ['nullable', 'string'],
        ]);

        $requirement = ComplianceRequirement::create($validated);

        $this->auditLogger->log('created', 'Compliance Requirements', [
            'requirement_id' => $requirement->id,
            'framework_id' => $requirement->framework_id,
            'status' => $requirement->status,
        ]);

        return redirect()->route('admin.requirements.show', $requirement)
            ->with('success', 'Compliance requirement created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ComplianceRequirement $requirement)
    {
        $requirement->load(['framework', 'controls', 'assessmentResults']);

        return view('admin.requirements.show', compact('requirement'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ComplianceRequirement $requirement)
    {
        $frameworks = ComplianceFrameworks::select('id', 'name')->orderBy('name')->get();

        return view('admin.requirements.edit', compact('requirement', 'frameworks'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ComplianceRequirement $requirement)
    {
        $validated = $request->validate([
            'framework_id'   => ['required', 'exists:compliance_frameworks,id'],
            'reference_code' => ['nullable', 'string', 'max:100'],
            'title'          => ['required', 'string', 'max:255'],
            'description'    => ['nullable', 'string'],
            'category'       => ['nullable', Rule::in(['Legal', 'Technical', 'Organizational', 'Operational', 'Privacy', 'Security'])],
            'status'         => ['required', Rule::in(['active', 'retired', 'pending'])],
            'priority'       => ['nullable', 'integer', 'min:1'],
            'guidance'       => ['nullable', 'string'],
        ]);

        $requirement->update($validated);

        $this->auditLogger->log('updated', 'Compliance Requirements', [
            'requirement_id' => $requirement->id,
            'framework_id' => $requirement->framework_id,
            'status' => $requirement->status,
        ]);

        return redirect()->route('admin.requirements.show', $requirement)
            ->with('success', 'Compliance requirement updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ComplianceRequirement $requirement)
    {
        $requirement->delete();

        $this->auditLogger->log('deleted', 'Compliance Requirements', [
            'requirement_id' => $requirement->id,
            'framework_id' => $requirement->framework_id,
        ]);

        return redirect()->route('admin.requirements.index')
            ->with('success', 'Compliance requirement deleted successfully.');
    }
}
