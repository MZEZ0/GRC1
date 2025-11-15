@extends('layouts.admin')

@section('title', $framework->name . ' — Framework')

@section('content')
<div class="p-6 space-y-6">
    <div class="flex items-center justify-between" data-aos="fade-up">
        <div>
            <h1 class="text-2xl font-bold text-foreground">{{ $framework->name }}</h1>
            <p class="text-sm text-muted-foreground">Version {{ $framework->version ?? 'N/A' }}</p>
        </div>
        <a href="{{ route('admin.frameworks.index') }}" class="px-4 py-2 bg-muted text-foreground rounded-md text-sm hover:opacity-80 transition">← Back</a>
    </div>

    <div class="bg-card border border-border/60 rounded-xl shadow-sm p-6 space-y-4" data-aos="fade-up" data-aos-delay="100">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div>
                <span class="text-muted-foreground block mb-1">Slug</span>
                <span class="font-medium text-foreground">{{ $framework->slug }}</span>
            </div>
            <div>
                <span class="text-muted-foreground block mb-1">Published</span>
                <span class="font-medium text-foreground">{{ $framework->published_at?->format('Y-m-d') ?? '—' }}</span>
            </div>
            <div>
                <span class="text-muted-foreground block mb-1">Created</span>
                <span class="font-medium text-foreground">{{ $framework->created_at->format('Y-m-d') }}</span>
            </div>
            <div>
                <span class="text-muted-foreground block mb-1">Requirements</span>
                <span class="font-medium text-foreground">{{ $framework->requirements->count() }}</span>
            </div>
        </div>

        <div>
            <span class="text-muted-foreground block mb-1">Description</span>
            <p class="text-sm text-foreground whitespace-pre-line">{{ $framework->description ?: 'No description provided.' }}</p>
        </div>

        <div class="pt-4 border-t border-border/60">
            <h2 class="text-lg font-semibold text-foreground mb-3">Recent Requirements</h2>
            <ul class="space-y-2 text-sm text-muted-foreground">
                @forelse($framework->requirements->take(5) as $requirement)
                    <li class="flex items-center justify-between">
                        <span>{{ $requirement->title }}</span>
                        <span class="text-xs text-muted-foreground">{{ $requirement->status }}</span>
                    </li>
                @empty
                    <li class="text-muted-foreground">No requirements linked yet.</li>
                @endforelse
            </ul>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-border/60">
            <a href="{{ route('admin.frameworks.edit', $framework) }}" class="px-4 py-2 bg-accent text-accent-foreground rounded-md text-sm hover:opacity-90 transition">Edit</a>
            <form action="{{ route('admin.frameworks.destroy', $framework) }}" method="POST" onsubmit="return confirm('Delete this framework?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-destructive text-destructive-foreground rounded-md text-sm hover:opacity-90 transition">Delete</button>
            </form>
        </div>
    </div>
</div>
@endsection
