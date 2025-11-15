@extends('layouts.admin')

@section('title', 'View Control')

@section('content')
<div class="p-6 space-y-6 max-w-4xl mx-auto">
    <div class="flex items-center justify-between" data-aos="fade-up">
        <div>
            <h1 class="text-2xl font-bold text-foreground">Control Details</h1>
            <p class="text-sm text-muted-foreground">Review ownership, linked risks, and mapped requirements.</p>
        </div>
        <a href="{{ route('admin.controls.index') }}" class="px-4 py-2 bg-muted text-foreground rounded-md hover:opacity-80 transition">← Back</a>
    </div>

    <div class="bg-card text-card-foreground rounded-xl border border-border/60 shadow-sm p-6 space-y-4" data-aos="fade-up" data-aos-delay="100">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2 class="text-lg font-semibold text-foreground mb-1">{{ $control->title }}</h2>
                <p class="text-sm text-muted-foreground whitespace-pre-line">{{ $control->description ?: 'No description provided.' }}</p>
            </div>
            <span class="text-xs text-muted-foreground px-2.5 py-1 rounded bg-muted/40">{{ $control->control_code }}</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <span class="text-muted-foreground block mb-1">Status</span>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-muted/60 text-foreground/80">{{ ucwords(str_replace('_', ' ', $control->status)) }}</span>
            </div>
            <div>
                <span class="text-muted-foreground block mb-1">Linked Policy</span>
                <span class="font-medium text-foreground">{{ $control->policy?->title ?? '—' }}</span>
            </div>
            <div>
                <span class="text-muted-foreground block mb-1">Owner</span>
                <span class="font-medium text-foreground">{{ $control->owner?->name ?? '—' }}</span>
            </div>
            <div>
                <span class="text-muted-foreground block mb-1">Updated</span>
                <span class="font-medium text-foreground">{{ $control->updated_at?->format('Y-m-d') ?? '—' }}</span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 pt-4 border-t border-border/60">
            <div>
                <h3 class="text-sm font-semibold text-foreground mb-2">Associated Risks</h3>
                <ul class="space-y-2 text-sm text-muted-foreground">
                    @forelse($control->risks as $risk)
                        <li><a href="{{ route('admin.risks.show', $risk) }}" class="text-accent hover:underline">{{ $risk->title }}</a></li>
                    @empty
                        <li>No risks linked yet.</li>
                    @endforelse
                </ul>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-foreground mb-2">Compliance Requirements</h3>
                <ul class="space-y-2 text-sm text-muted-foreground">
                    @forelse($control->requirements as $requirement)
                        <li class="flex items-center justify-between">
                            <span>{{ $requirement->title }}</span>
                            <span class="text-xs text-muted-foreground">{{ ucwords(str_replace('_', ' ', $requirement->pivot->coverage)) }}</span>
                        </li>
                    @empty
                        <li>No requirements mapped.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        <div class="pt-4 border-t border-border/60 flex items-center justify-end gap-3">
            <a href="{{ route('admin.controls.edit', $control) }}" class="px-4 py-2 bg-accent text-accent-foreground rounded-md hover:opacity-90 transition">Edit</a>
            <form action="{{ route('admin.controls.destroy', $control) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this control?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-destructive text-destructive-foreground rounded-md hover:opacity-90 transition">Delete</button>
            </form>
        </div>
    </div>
</div>
@endsection
