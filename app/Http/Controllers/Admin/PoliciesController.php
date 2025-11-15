<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Policies;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class PoliciesController extends Controller
{
    public function __construct(private readonly AuditLogger $auditLogger)
    {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $policies = QueryBuilder::for(Policies::query()->with('owner'))
            ->allowedFilters([
                AllowedFilter::partial('title'),
                AllowedFilter::exact('status'),
                AllowedFilter::exact('category'),
            ])
            ->allowedSorts(['title', 'status', 'review_date', 'created_at'])
            ->defaultSort('-created_at')
            ->paginate(10)
            ->appends($request->query());

        if ($request->ajax()) {
            return view('admin.policies.partials.table', compact('policies'))->render();
        }

        return view('admin.policies.index', compact('policies'));
    }

    /**
     * Show the form for creating a new policy.
     */
    public function create()
    {
        return view('admin.policies.create');
    }

    /**
     * Store a newly created policy in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in(['draft', 'under_review', 'approved', 'published'])],
            'review_date' => ['nullable', 'date'],
            'document' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx', 'max:5120'],
        ]);

        if ($request->hasFile('document')) {
            $path = $request->file('document')->store('policy-documents');
            $validated['document_path'] = $path;
        }

        $validated['owner_id'] = $request->user()->id;

        $policy = Policies::create($validated);

        $this->auditLogger->log('created', 'Policies', [
            'policy_id' => $policy->id,
            'title' => $policy->title,
            'status' => $policy->status,
        ]);

        return redirect()->route('admin.policies.show', $policy)
            ->with('success', 'Policy created successfully.');
    }

    /**
     * Display the specified policy.
     */
    public function show(Policies $policy)
    {
        return view('admin.policies.show', compact('policy'));
    }

    /**
     * Show the form for editing the specified policy.
     */
    public function edit(Policies $policy)
    {
        return view('admin.policies.edit', compact('policy'));
    }

    /**
     * Update the specified policy in storage.
     */
    public function update(Request $request, Policies $policy)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in(['draft', 'under_review', 'approved', 'published'])],
            'review_date' => ['nullable', 'date'],
            'document' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx', 'max:5120'],
        ]);

        if ($request->hasFile('document')) {
            if ($policy->document_path) {
                Storage::delete($policy->document_path);
            }
            $validated['document_path'] = $request->file('document')->store('policy-documents');
        }

        $policy->update($validated);

        $this->auditLogger->log('updated', 'Policies', [
            'policy_id' => $policy->id,
            'title' => $policy->title,
            'status' => $policy->status,
        ]);

        return redirect()->route('admin.policies.show', $policy)
            ->with('success', 'Policy updated successfully.');
    }

    /**
     * Remove the specified policy from storage.
     */
    public function destroy(Policies $policy)
    {
        if ($policy->document_path) {
            Storage::delete($policy->document_path);
        }

        $policy->delete();

        $this->auditLogger->log('deleted', 'Policies', [
            'policy_id' => $policy->id,
            'title' => $policy->title,
        ]);

        return redirect()->route('admin.policies.index')
            ->with('success', 'Policy deleted successfully.');
    }

    public function download(Policies $policy)
    {
        abort_if(! $policy->document_path, 404);

        $this->auditLogger->log('downloaded', 'Policies', [
            'policy_id' => $policy->id,
            'title' => $policy->title,
        ]);

        return Storage::download($policy->document_path);
    }
}
