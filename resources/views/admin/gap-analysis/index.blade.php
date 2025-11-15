@extends('layouts.admin')

@section('title', 'Gap Analysis')

@section('content')
<div class="p-6 space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between" data-aos="fade-up">
        <div>
            <h1 class="text-2xl font-bold text-foreground">Gap Analysis</h1>
            <p class="text-muted-foreground text-sm">Identify unmet requirements across your compliance frameworks.</p>
        </div>
    </div>

    <div class="bg-card text-card-foreground border border-border/60 rounded-xl p-6 space-y-5" data-aos="fade-up" data-aos-delay="50">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="framework_id" class="block text-sm font-medium text-foreground mb-1">Compliance Framework</label>
                <select id="framework_id" name="framework_id" onchange="this.form.submit()"
                        class="w-full bg-input border border-border text-foreground rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-ring/50 focus:border-ring/50 transition">
                    @foreach($frameworks as $framework)
                        <option value="{{ $framework->id }}" {{ optional($selectedFramework)->id === $framework->id ? 'selected' : '' }}>
                            {{ $framework->name }} ({{ $framework->requirements_count }} requirements)
                        </option>
                    @endforeach
                </select>
            </div>
        </form>

        @if($selectedFramework)
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="rounded-lg border border-border/60 bg-muted/40 p-4">
                    <p class="text-xs uppercase tracking-wide text-muted-foreground">Implemented</p>
                    <p class="text-2xl font-semibold text-emerald-500">{{ $summary['implemented'] }}</p>
                    <p class="text-xs text-muted-foreground">{{ $summary['implemented_percent'] }}% of requirements</p>
                </div>
                <div class="rounded-lg border border-border/60 bg-muted/40 p-4">
                    <p class="text-xs uppercase tracking-wide text-muted-foreground">In Progress</p>
                    <p class="text-2xl font-semibold text-amber-500">{{ $summary['in_progress'] }}</p>
                    <p class="text-xs text-muted-foreground">{{ $summary['in_progress_percent'] }}% of requirements</p>
                </div>
                <div class="rounded-lg border border-border/60 bg-muted/40 p-4">
                    <p class="text-xs uppercase tracking-wide text-muted-foreground">Missing</p>
                    <p class="text-2xl font-semibold text-red-500">{{ $summary['missing'] }}</p>
                    <p class="text-xs text-muted-foreground">{{ $summary['missing_percent'] }}% of requirements</p>
                </div>
            </div>
        @endif
    </div>

    @if($selectedFramework)
        <div class="overflow-x-auto border border-border/60 rounded-xl bg-card" data-aos="fade-up" data-aos-delay="100">
            <table class="min-w-full text-sm">
                <thead class="bg-muted/40 text-muted-foreground uppercase text-xs tracking-wide">
                    <tr>
                        <th class="px-4 py-3 text-left">Requirement</th>
                        <th class="px-4 py-3 text-left">Category</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Mapped Controls</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border/60">
                    @forelse($requirements as $item)
                        <tr class="hover:bg-muted/30 transition">
                            <td class="px-4 py-3">
                                <p class="font-medium text-foreground">{{ $item['requirement']->title }}</p>
                                <p class="text-xs text-muted-foreground">{{ $item['requirement']->reference_code }}</p>
                            </td>
                            <td class="px-4 py-3 text-muted-foreground">{{ $item['requirement']->category ?? '—' }}</td>
                            <td class="px-4 py-3">
                                @php
                                    $statusClasses = [
                                        'implemented' => 'bg-emerald-500/20 text-emerald-500',
                                        'in_progress' => 'bg-amber-500/20 text-amber-500',
                                        'missing' => 'bg-red-500/20 text-red-500',
                                    ];
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium {{ $statusClasses[$item['status']] }}">
                                    {{ ucwords(str_replace('_', ' ', $item['status'])) }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                @if($item['controls']->isNotEmpty())
                                    <ul class="space-y-1 text-xs text-muted-foreground">
                                        @foreach($item['controls'] as $control)
                                            <li>• {{ $control->title }} ({{ ucwords(str_replace('_', ' ', $control->pivot->coverage)) }})</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <span class="text-xs text-muted-foreground">No controls mapped</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-muted-foreground">No requirements found for this framework.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
