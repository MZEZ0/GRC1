@extends('layouts.admin')

@section('title', 'Mitigations')

@section('content')
<div class="p-6 space-y-6">
    <div class="flex justify-between items-center" data-aos="fade-up">
        <div>
            <h1 class="text-2xl font-bold text-foreground">Mitigation Actions</h1>
            <p class="text-sm text-muted-foreground">Track remediation tasks for outstanding risks.</p>
        </div>
        <a href="{{ route('admin.mitigations.create') }}" class="bg-foreground text-background px-4 py-2 rounded-md text-sm hover:opacity-90 transition">+ New Mitigation</a>
    </div>

    <div class="flex flex-wrap gap-4 items-center" data-aos="fade-up" data-aos-delay="50">
        <input type="text" id="search-title" placeholder="Search title..."
               class="border border-border bg-input text-foreground rounded-md px-3 py-2 text-sm w-64 focus:ring-2 focus:ring-ring/50">

        <select id="filter-status" class="border border-border bg-input text-foreground rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-ring/50">
            <option value="">All Statuses</option>
            <option value="planned">Planned</option>
            <option value="in_progress">In Progress</option>
            <option value="completed">Completed</option>
        </select>
    </div>

    <div id="mitigations-table" data-aos="fade-up" data-aos-delay="100">
        @include('admin.mitigations.partials.table')
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const tableDiv = document.querySelector('#mitigations-table');
        const titleInput = document.querySelector('#search-title');
        const statusSelect = document.querySelector('#filter-status');

        function fetchData() {
            const query = new URLSearchParams({
                'filter[title]': titleInput.value,
                'filter[status]': statusSelect.value,
            }).toString();

            fetch(`{{ route('admin.mitigations.index') }}?${query}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
                .then(res => res.text())
                .then(html => { tableDiv.innerHTML = html; });
        }

        const debounce = (fn, delay) => {
            let timer;
            return (...args) => {
                clearTimeout(timer);
                timer = setTimeout(() => fn(...args), delay);
            };
        };

        const debouncedFetch = debounce(fetchData, 250);
        titleInput.addEventListener('input', debouncedFetch);
        statusSelect.addEventListener('change', fetchData);
    });
</script>
@endpush
