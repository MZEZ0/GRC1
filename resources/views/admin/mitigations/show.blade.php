@extends('layouts.admin')

@section('title', $mitigation->title . ' — Mitigation')

@section('content')
<div class="p-6 space-y-6 max-w-3xl mx-auto">
    <div class="flex items-center justify-between" data-aos="fade-up">
        <div>
            <h1 class="text-2xl font-bold text-foreground">Mitigation Detail</h1>
            <p class="text-sm text-muted-foreground">Full context for this remediation action.</p>
        </div>
        <a href="{{ route('admin.mitigations.index') }}" class="px-4 py-2 bg-muted text-foreground rounded-md text-sm hover:opacity-80 transition">← Back</a>
    </div>

    <div class="bg-card border border-border/60 rounded-xl shadow-sm p-6 space-y-4" data-aos="fade-up" data-aos-delay="100">
        <div>
            <h2 class="text-lg font-semibold text-foreground mb-2">{{ $mitigation->title }}</h2>
            <p class="text-sm text-muted-foreground whitespace-pre-line">{{ $mitigation->description ?: 'No details recorded.' }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div>
                <span class="text-muted-foreground block mb-1">Risk</span>
                <span class="font-medium text-foreground">{{ $mitigation->risk?->title ?? '—' }}</span>
            </div>
            <div>
                <span class="text-muted-foreground block mb-1">Status</span>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-muted/60 text-foreground/80">{{ ucwords(str_replace('_', ' ', $mitigation->status)) }}</span>
            </div>
            <div>
                <span class="text-muted-foreground block mb-1">Owner</span>
                <span class="font-medium text-foreground">{{ $mitigation->owner?->name ?? '—' }}</span>
            </div>
            <div>
                <span class="text-muted-foreground block mb-1">Due Date</span>
                <span class="font-medium text-foreground">{{ $mitigation->due_date?->format('Y-m-d') ?? '—' }}</span>
            </div>
        </div>

        <div class="pt-4 border-t border-border/60 flex items-center justify-end gap-3">
            <a href="{{ route('admin.mitigations.edit', $mitigation) }}" class="px-4 py-2 bg-accent text-accent-foreground rounded-md text-sm hover:opacity-90 transition">Edit</a>
            <form action="{{ route('admin.mitigations.destroy', $mitigation) }}" method="POST" onsubmit="return confirm('Delete this mitigation action?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-destructive text-destructive-foreground rounded-md text-sm hover:opacity-90 transition">Delete</button>
            </form>
        </div>
    </div>
</div>
@endsection
