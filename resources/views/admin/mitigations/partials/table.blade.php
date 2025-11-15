@if($mitigations->count())
    <div class="overflow-x-auto border border-border/60 rounded-lg bg-card">
        <table class="min-w-full text-sm">
            <thead class="bg-muted/40 text-muted-foreground uppercase text-xs tracking-wide">
                <tr>
                    <th class="px-4 py-3 text-left">Title</th>
                    <th class="px-4 py-3 text-left">Risk</th>
                    <th class="px-4 py-3 text-left">Owner</th>
                    <th class="px-4 py-3 text-left">Due</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border/60">
                @foreach($mitigations as $mitigation)
                    <tr class="hover:bg-muted/30 transition">
                        <td class="px-4 py-3 font-medium text-foreground">{{ $mitigation->title }}</td>
                        <td class="px-4 py-3 text-muted-foreground">{{ $mitigation->risk?->title ?? '—' }}</td>
                        <td class="px-4 py-3 text-muted-foreground">{{ $mitigation->owner?->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-muted-foreground">{{ $mitigation->due_date?->format('Y-m-d') ?? '—' }}</td>
                        <td class="px-4 py-3">
                            @php
                                $statusStyles = [
                                    'planned' => 'bg-blue-500/20 text-blue-500',
                                    'in_progress' => 'bg-amber-500/20 text-amber-500',
                                    'completed' => 'bg-emerald-500/20 text-emerald-500',
                                ];
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium {{ $statusStyles[$mitigation->status] ?? 'bg-muted/50 text-muted-foreground' }}">
                                {{ ucwords(str_replace('_', ' ', $mitigation->status)) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('admin.mitigations.show', $mitigation) }}" class="text-accent hover:underline text-xs">View</a>
                            <a href="{{ route('admin.mitigations.edit', $mitigation) }}" class="text-blue-400 hover:underline text-xs">Edit</a>
                            <form action="{{ route('admin.mitigations.destroy', $mitigation) }}" method="POST" class="inline" onsubmit="return confirm('Delete this mitigation action?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-400 hover:underline text-xs">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        {{ $mitigations->links('pagination::tailwind') }}
    </div>
@else
    <div class="border border-border/60 rounded-lg bg-card text-center py-10 text-muted-foreground text-sm">
        No mitigation actions recorded yet.
    </div>
@endif
