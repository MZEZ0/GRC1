@extends('layouts.admin')

@section('title', 'Audit Log Entry')

@section('content')
<div class="p-6 space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-foreground">Audit Log Entry</h1>
            <p class="text-sm text-muted-foreground">Detailed record of a single governance action.</p>
        </div>
        <a href="{{ route('admin.audit-logs.index') }}" class="text-sm text-accent hover:underline">← Back to logs</a>
    </div>

    <div class="bg-card border border-border/60 rounded-lg p-6 space-y-4">
        <div class="grid md:grid-cols-2 gap-4 text-sm">
            <div>
                <h2 class="text-xs font-semibold text-muted-foreground uppercase tracking-wide">Action</h2>
                <p class="text-foreground font-medium">{{ ucfirst($auditLog->action) }}</p>
            </div>
            <div>
                <h2 class="text-xs font-semibold text-muted-foreground uppercase tracking-wide">Module</h2>
                <p class="text-foreground font-medium">{{ $auditLog->module }}</p>
            </div>
            <div>
                <h2 class="text-xs font-semibold text-muted-foreground uppercase tracking-wide">Performed By</h2>
                <p class="text-foreground font-medium">{{ $auditLog->user?->name ?? 'System' }}</p>
            </div>
            <div>
                <h2 class="text-xs font-semibold text-muted-foreground uppercase tracking-wide">IP Address</h2>
                <p class="text-foreground font-medium">{{ $auditLog->ip_address ?? '—' }}</p>
            </div>
            <div>
                <h2 class="text-xs font-semibold text-muted-foreground uppercase tracking-wide">Timestamp</h2>
                <p class="text-foreground font-medium">{{ $auditLog->created_at->format('Y-m-d H:i:s') }}</p>
            </div>
        </div>

        <div>
            <h2 class="text-xs font-semibold text-muted-foreground uppercase tracking-wide mb-2">Details</h2>
            <pre class="bg-muted/40 border border-border/60 rounded-md p-4 text-xs overflow-x-auto">{{ json_encode($auditLog->details, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
        </div>
    </div>
</div>
@endsection
