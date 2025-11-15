<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assessments;
use App\Models\ComplianceRequirement;
use App\Models\Controls;
use App\Models\Risks;

class DashboardController extends Controller
{
    public function index()
    {
        $riskHeatmap = Risks::select('impact', 'likelihood', 'title', 'risk_code', 'severity')
            ->get()
            ->map(fn ($risk) => [
                'x' => $risk->impact,
                'y' => $risk->likelihood,
                'label' => "{$risk->risk_code} — {$risk->title}",
                'severity' => $risk->severity,
            ]);

        $assessmentTrend = Assessments::selectRaw('DATE_FORMAT(assessment_date, "%b %Y") as month, AVG(score) as avg_score')
            ->whereNotNull('assessment_date')
            ->groupBy('month')
            ->orderByRaw('MIN(assessment_date) asc')
            ->limit(6)
            ->get();

        $riskStatus = Risks::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $metrics = [
            'activeRisks' => Risks::where('status', '!=', 'closed')->count(),
            'openAssessments' => Assessments::where('status', '!=', 'Closed')->count(),
            'controlsImplemented' => Controls::where('status', 'implemented')->count(),
            'complianceCoverage' => $this->calculateComplianceCoverage(),
        ];

        $recentAssessments = Assessments::with('framework')
            ->latest('assessment_date')
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'heatmap' => $riskHeatmap,
            'trend' => $assessmentTrend,
            'status' => $riskStatus,
            'metrics' => $metrics,
            'recentAssessments' => $recentAssessments,
        ]);
    }

    protected function calculateComplianceCoverage(): float
    {
        $totalRequirements = ComplianceRequirement::count();

        if ($totalRequirements === 0) {
            return 0.0;
        }

        $covered = ComplianceRequirement::whereHas('controls', function ($query) {
            $query->wherePivot('coverage', 'implemented');
        })->count();

        return round(($covered / $totalRequirements) * 100, 1);
    }
}
