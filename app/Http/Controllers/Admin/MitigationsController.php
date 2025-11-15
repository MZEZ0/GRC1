<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mitigations;
use App\Models\Risks;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class MitigationsController extends Controller
{
    public function __construct(private readonly AuditLogger $auditLogger)
    {
    }

    public function index(Request $request)
    {
        $mitigations = QueryBuilder::for(Mitigations::with('risk'))
            ->allowedFilters([
                AllowedFilter::partial('title'),
                AllowedFilter::exact('status'),
            ])
            ->allowedSorts(['title', 'due_date', 'status', 'created_at'])
            ->defaultSort('-created_at')
            ->paginate(10)
            ->appends($request->query());

        if ($request->ajax()) {
            return view('admin.mitigations.partials.table', compact('mitigations'))->render();
        }

        return view('admin.mitigations.index', compact('mitigations'));
    }

    public function create()
    {
        $risks = Risks::select('id', 'title')->orderBy('title')->get();

        return view('admin.mitigations.create', compact('risks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'risk_id' => ['required', 'exists:risks,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'owner_id' => ['nullable', 'exists:users,id'],
            'due_date' => ['nullable', 'date'],
            'status' => ['required', Rule::in(['planned', 'in_progress', 'completed'])],
        ]);

        if (empty($validated['owner_id'])) {
            $validated['owner_id'] = $request->user()->id;
        }

        $mitigation = Mitigations::create($validated);

        $this->auditLogger->log('created', 'Mitigations', [
            'mitigation_id' => $mitigation->id,
            'risk_id' => $mitigation->risk_id,
            'status' => $mitigation->status,
        ]);

        return redirect()->route('admin.mitigations.show', $mitigation)
            ->with('success', 'Mitigation created successfully.');
    }

    public function show(Mitigations $mitigation)
    {
        $mitigation->load('risk');

        return view('admin.mitigations.show', compact('mitigation'));
    }

    public function edit(Mitigations $mitigation)
    {
        $risks = Risks::select('id', 'title')->orderBy('title')->get();

        return view('admin.mitigations.edit', compact('mitigation', 'risks'));
    }

    public function update(Request $request, Mitigations $mitigation)
    {
        $validated = $request->validate([
            'risk_id' => ['required', 'exists:risks,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'owner_id' => ['nullable', 'exists:users,id'],
            'due_date' => ['nullable', 'date'],
            'status' => ['required', Rule::in(['planned', 'in_progress', 'completed'])],
        ]);

        if (empty($validated['owner_id'])) {
            $validated['owner_id'] = $mitigation->owner_id;
        }

        $mitigation->update($validated);

        $this->auditLogger->log('updated', 'Mitigations', [
            'mitigation_id' => $mitigation->id,
            'risk_id' => $mitigation->risk_id,
            'status' => $mitigation->status,
        ]);

        return redirect()->route('admin.mitigations.show', $mitigation)
            ->with('success', 'Mitigation updated successfully.');
    }

    public function destroy(Mitigations $mitigation)
    {
        $mitigation->delete();

        $this->auditLogger->log('deleted', 'Mitigations', [
            'mitigation_id' => $mitigation->id,
            'risk_id' => $mitigation->risk_id,
        ]);

        return redirect()->route('admin.mitigations.index')
            ->with('success', 'Mitigation deleted successfully.');
    }
}
