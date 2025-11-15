@extends('layouts.admin')

@section('title', 'Compliance Frameworks')

@section('content')
<div class="p-6 space-y-6">
    <div class="flex justify-between items-center" data-aos="fade-up">
        <div>
            <h1 class="text-2xl font-bold text-foreground">Compliance Frameworks</h1>
            <p class="text-sm text-muted-foreground">Manage standards such as ISO 27001, NIST, and CIS controls.</p>
        </div>
        <a href="{{ route('admin.frameworks.create') }}" class="bg-foreground text-background px-4 py-2 rounded-md text-sm hover:opacity-90 transition">+ New Framework</a>
    </div>

    <div class="bg-card border border-border/60 rounded-xl shadow-sm overflow-hidden" data-aos="fade-up" data-aos-delay="50">
        <table class="min-w-full text-sm">
            <thead class="bg-muted/40 text-muted-foreground uppercase text-xs tracking-wide">
                <tr>
                    <th class="px-4 py-3 text-left">Name</th>
                    <th class="px-4 py-3 text-left">Version</th>
                    <th class="px-4 py-3 text-left">Published</th>
                    <th class="px-4 py-3 text-left">Requirements</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border/60">
                @forelse($frameworks as $framework)
                    <tr class="hover:bg-muted/30 transition">
                        <td class="px-4 py-3 font-medium text-foreground">{{ $framework->name }}</td>
                        <td class="px-4 py-3 text-muted-foreground">{{ $framework->version ?? '—' }}</td>
                        <td class="px-4 py-3 text-muted-foreground">{{ $framework->published_at?->format('Y-m-d') ?? '—' }}</td>
                        <td class="px-4 py-3 text-muted-foreground">{{ $framework->requirements_count }}</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('admin.frameworks.show', $framework) }}" class="text-accent hover:underline text-xs">View</a>
                            <a href="{{ route('admin.frameworks.edit', $framework) }}" class="text-blue-400 hover:underline text-xs">Edit</a>
                            <form action="{{ route('admin.frameworks.destroy', $framework) }}" method="POST" class="inline" onsubmit="return confirm('Delete this framework?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-400 hover:underline text-xs">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-muted-foreground">No frameworks configured yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $frameworks->links('pagination::tailwind') }}
    </div>
</div>
@endsection
