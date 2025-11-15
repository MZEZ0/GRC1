<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ComplianceFrameworks;
use Illuminate\Http\Request;

class GapAnalysisController extends Controller
{
    public function __invoke(Request $request)
    {
        $frameworks = ComplianceFrameworks::withCount('requirements')->orderBy('name')->get();
        $frameworkId = $request->input('framework_id', $frameworks->first()?->id);
        $selectedFramework = null;
        $requirements = collect();
        $summary = [
            'implemented' => 0,
            'in_progress' => 0,
            'missing' => 0,
        ];

        if ($frameworkId) {
            $selectedFramework = ComplianceFrameworks::with(['requirements.controls' => function ($query) {
                $query->select('controls.id', 'title');
            }])->find($frameworkId);

            if ($selectedFramework) {
                $requirements = $selectedFramework->requirements->map(function ($requirement) use (&$summary) {
                    $coverage = $requirement->controls->map(fn ($control) => $control->pivot->coverage)->unique();

                    if ($coverage->contains('implemented')) {
                        $status = 'implemented';
                    } elseif ($coverage->isNotEmpty()) {
                        $status = 'in_progress';
                    } else {
                        $status = 'missing';
                    }

                    $summary[$status]++;

                    return [
                        'requirement' => $requirement,
                        'status' => $status,
                        'controls' => $requirement->controls,
                    ];
                });
            }
        }

        $total = max(1, $requirements->count());
        $summary['implemented_percent'] = round(($summary['implemented'] / $total) * 100, 1);
        $summary['in_progress_percent'] = round(($summary['in_progress'] / $total) * 100, 1);
        $summary['missing_percent'] = round(($summary['missing'] / $total) * 100, 1);

        return view('admin.gap-analysis.index', [
            'frameworks' => $frameworks,
            'selectedFramework' => $selectedFramework,
            'requirements' => $requirements,
            'summary' => $summary,
        ]);
    }
}
