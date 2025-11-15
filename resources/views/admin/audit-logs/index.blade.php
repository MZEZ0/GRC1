@extends('layouts.admin')

@section('title', 'Audit Logs')

@section('content')
<div class="p-6 space-y-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-foreground">Audit Logs</h1>
            <p class="text-sm text-muted-foreground">Traceable record of key actions across the GRC platform.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.audit-logs.index') }}"
          class="grid md:grid-cols-4 gap-4 bg-card border border-border/60 rounded-lg p-4">
        <div>
            <label class="block text-xs font-semibold text-muted-foreground mb-1">Action</label>
            <input type="text" name="filter[action]" value="{{ request('filter.action') }}"
                   class="w-full rounded-md border border-border bg-background px-3 py-2 text-sm" placeholder="created">
        </div>
        <div>
            <label class="block text-xs font-semibold text-muted-foreground mb-1">Module</label>
            <input type="text" name="filter[module]" value="{{ request('filter.module') }}"
                   class="w-full rounded-md border border-border bg-background px-3 py-2 text-sm" placeholder="Risks">
        </div>
        <div>
            <label class="block text-xs font-semibold text-muted-foreground mb-1">User ID</label>
            <input type="number" name="filter[user_id]" value="{{ request('filter.user_id') }}"
                   class="w-full rounded-md border border-border bg-background px-3 py-2 text-sm" placeholder="42">
        </div>
        <div class="flex items-end gap-2">
            <button type="submit"
                    class="bg-foreground text-background px-4 py-2 rounded-md text-sm font-medium">Apply</button>
            <a href="{{ route('admin.audit-logs.index') }}"
               class="text-sm text-muted-foreground hover:text-foreground">Reset</a>
        </div>
    </form>

    <div id="audit-log-table" data-fetch-url="{{ route('admin.audit-logs.index') }}">
        @include('admin.audit-logs.partials.table', ['logs' => $logs])
    </div>
</div>
@endsection
