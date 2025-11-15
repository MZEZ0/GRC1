@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="p-6 space-y-6">
    <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between" data-aos="fade-up">
        <div>
            <h1 class="text-2xl font-bold text-foreground">Operational Overview</h1>
            <p class="text-sm text-muted-foreground">Real-time insight into risks, controls, and compliance status.</p>
        </div>
    </div>

    {{-- KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5" data-aos="fade-up" data-aos-delay="50">
        <x-dashboard.metric title="Active Risks" :value="$metrics['activeRisks']" subtitle="Open risks requiring attention" icon="warning" />
        <x-dashboard.metric title="Open Assessments" :value="$metrics['openAssessments']" subtitle="Assessments not yet closed" icon="assignment" />
        <x-dashboard.metric title="Controls Implemented" :value="$metrics['controlsImplemented']" subtitle="Live technical/administrative controls" icon="shield" />
        <x-dashboard.metric title="Requirements Covered" :value="$metrics['complianceCoverage'] . '%'" subtitle="Clause coverage across frameworks" icon="task" />
    </div>

    {{-- Charts --}}
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6" data-aos="fade-up" data-aos-delay="100">
        <div class="bg-card border border-border/60 rounded-xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-foreground">Risk Heatmap</h2>
                <span class="text-xs text-muted-foreground">Likelihood vs Impact</span>
            </div>
            <canvas id="riskHeatmap" class="w-full h-64"></canvas>
        </div>
        <div class="bg-card border border-border/60 rounded-xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-foreground">Assessment Trend</h2>
                <span class="text-xs text-muted-foreground">Average score by period</span>
            </div>
            <canvas id="assessmentTrend" class="w-full h-64"></canvas>
        </div>
    </div>

    {{-- Assessment List --}}
    <div class="bg-card border border-border/60 rounded-xl p-6 shadow-sm" data-aos="fade-up" data-aos-delay="150">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-lg font-semibold text-foreground">Recent Assessments</h2>
                <p class="text-xs text-muted-foreground">Latest audits and reviews from your compliance program.</p>
            </div>
            <a href="{{ route('admin.assessments.index') }}" class="text-sm text-accent hover:underline">View all</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="text-muted-foreground uppercase text-xs tracking-wide border-b border-border/60">
                    <tr>
                        <th class="px-4 py-3 text-left">Assessment</th>
                        <th class="px-4 py-3 text-left">Framework</th>
                        <th class="px-4 py-3 text-left">Scheduled</th>
                        <th class="px-4 py-3 text-left">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border/60">
                    @forelse($recentAssessments as $assessment)
                        <tr class="hover:bg-muted/30 transition">
                            <td class="px-4 py-3 font-medium text-foreground">{{ $assessment->title }}</td>
                            <td class="px-4 py-3 text-muted-foreground">{{ $assessment->framework?->name ?? '—' }}</td>
                            <td class="px-4 py-3 text-muted-foreground">{{ $assessment->assessment_date?->format('Y-m-d') ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-muted/60 text-foreground/80">
                                    {{ $assessment->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-muted-foreground">No assessments scheduled yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const heatmapData = @json($heatmap);
        const trendData = @json($trend);
        const severityColors = {
            low: '#10b981',
            medium: '#f59e0b',
            high: '#f97316',
            critical: '#ef4444',
        };

        new Chart(document.getElementById('riskHeatmap'), {
            type: 'scatter',
            data: {
                datasets: [{
                    label: 'Risks',
                    data: heatmapData,
                    backgroundColor: ctx => severityColors[ctx.raw.severity] || '#6366f1',
                    pointRadius: 7,
                    pointHoverRadius: 9,
                    borderColor: 'rgba(15,23,42,0.2)',
                }],
            },
            options: {
                maintainAspectRatio: false,
                scales: {
                    x: {
                        title: { display: true, text: 'Impact' },
                        min: 0.5,
                        max: 5.5,
                        ticks: { stepSize: 1 },
                    },
                    y: {
                        title: { display: true, text: 'Likelihood' },
                        min: 0.5,
                        max: 5.5,
                        ticks: { stepSize: 1 },
                    },
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: ctx => ctx.raw.label,
                        },
                    },
                },
            },
        });

        new Chart(document.getElementById('assessmentTrend'), {
            type: 'line',
            data: {
                labels: trendData.map(item => item.month),
                datasets: [{
                    label: 'Average Score',
                    data: trendData.map(item => item.avg_score ?? 0),
                    borderColor: '#6366f1',
                    backgroundColor: 'rgba(99,102,241,0.2)',
                    tension: 0.4,
                    fill: true,
                }],
            },
            options: {
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                    }
                }
            }
        });
    });
</script>
@endpush
