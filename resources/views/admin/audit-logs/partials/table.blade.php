<div class="bg-card border border-border/60 rounded-lg overflow-hidden">
    <table class="min-w-full divide-y divide-border/60">
        <thead class="bg-muted/40 text-xs uppercase tracking-wide text-muted-foreground">
            <tr>
                <th class="px-4 py-3 text-left">Timestamp</th>
                <th class="px-4 py-3 text-left">Action</th>
                <th class="px-4 py-3 text-left">Module</th>
                <th class="px-4 py-3 text-left">User</th>
                <th class="px-4 py-3 text-left">Details</th>
                <th class="px-4 py-3 text-right">&nbsp;</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-border/60">
            @forelse($logs as $log)
                <tr class="text-sm text-foreground/90">
                    <td class="px-4 py-3 whitespace-nowrap">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                    <td class="px-4 py-3">{{ ucfirst($log->action) }}</td>
                    <td class="px-4 py-3">{{ $log->module }}</td>
                    <td class="px-4 py-3">{{ $log->user?->name ?? 'System' }}</td>
                    <td class="px-4 py-3">
                        <code class="block bg-muted/40 rounded px-2 py-1 text-xs overflow-x-auto">
                            {{ \Illuminate\Support\Str::limit(json_encode($log->details, JSON_PRETTY_PRINT), 120) }}
                        </code>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('admin.audit-logs.show', $log) }}" class="text-sm text-accent hover:underline">View</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-6 text-center text-sm text-muted-foreground">
                        No audit log entries found for the selected filters.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="px-4 py-3 border-t border-border/60">
        {{ $logs->links() }}
    </div>
</div>
