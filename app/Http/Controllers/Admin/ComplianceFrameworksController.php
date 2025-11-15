<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ComplianceFrameworks;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class ComplianceFrameworksController extends Controller
{
    public function __construct(private readonly AuditLogger $auditLogger)
    {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $frameworks = QueryBuilder::for(ComplianceFrameworks::query()->withCount('requirements'))
            ->allowedFilters([
                AllowedFilter::partial('name'),
                AllowedFilter::partial('version'),
            ])
            ->allowedSorts(['name', 'version', 'published_at', 'created_at'])
            ->defaultSort('name')
            ->paginate(10)
            ->appends($request->query());

        return view('admin.frameworks.index', compact('frameworks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.frameworks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:compliance_frameworks,slug'],
            'version' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
            'published_at' => ['nullable', 'date'],
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $framework = ComplianceFrameworks::create($validated);

        $this->auditLogger->log('created', 'Compliance Frameworks', [
            'framework_id' => $framework->id,
            'name' => $framework->name,
            'version' => $framework->version,
        ]);

        return redirect()->route('admin.frameworks.show', $framework)
            ->with('success', 'Framework created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ComplianceFrameworks $framework)
    {
        $framework->load('requirements');

        return view('admin.frameworks.show', compact('framework'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ComplianceFrameworks $framework)
    {
        return view('admin.frameworks.edit', compact('framework'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ComplianceFrameworks $framework)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('compliance_frameworks', 'slug')->ignore($framework->id)],
            'version' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
            'published_at' => ['nullable', 'date'],
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $framework->update($validated);

        $this->auditLogger->log('updated', 'Compliance Frameworks', [
            'framework_id' => $framework->id,
            'name' => $framework->name,
            'version' => $framework->version,
        ]);

        return redirect()->route('admin.frameworks.show', $framework)
            ->with('success', 'Framework updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ComplianceFrameworks $framework)
    {
        $framework->delete();

        $this->auditLogger->log('deleted', 'Compliance Frameworks', [
            'framework_id' => $framework->id,
            'name' => $framework->name,
        ]);

        return redirect()->route('admin.frameworks.index')
            ->with('success', 'Framework deleted successfully.');
    }
}
