@extends('layouts.admin')

@section('title', 'Policies')

@section('content')
<div class="p-6 space-y-6">
    {{-- ===== Header ===== --}}
    <div class="flex justify-between items-center" data-aos="fade-up">
        <div>
            <h1 class="text-2xl font-bold text-foreground">Policies</h1>
            <p class="text-muted-foreground text-sm">Manage and review all organizational policies</p>
        </div>
        <a href="{{ route('admin.policies.create') }}"
           class="bg-foreground text-background px-4 py-2 rounded-md hover:opacity-90 transition">
           + New Policy
        </a>
    </div>

    {{-- ===== Filters ===== --}}
    <div class="flex flex-wrap gap-4 items-center" data-aos="fade-up" data-aos-delay="100">
        <input type="text" id="search-title" placeholder="Search title..."
               class="border border-border bg-input text-foreground rounded-md px-3 py-2 text-sm w-64 focus:ring-2 focus:ring-ring/50">

        <select id="filter-status"
                class="border border-border bg-input text-foreground rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-ring/50">
            <option value="">All Statuses</option>
            <option value="draft">Draft</option>
            <option value="under_review">Under Review</option>
            <option value="approved">Approved</option>
            <option value="published">Published</option>
        </select>
    </div>

    {{-- ===== Data Table ===== --}}
    <div id="policies-table" data-aos="fade-up" data-aos-delay="150">
        @include('admin.policies.partials.table')
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const tableDiv = document.querySelector('#policies-table');
    const titleInput = document.querySelector('#search-title');
    const statusSelect = document.querySelector('#filter-status');

    function fetchData() {
        const query = new URLSearchParams({
            'filter[title]': titleInput.value,
            'filter[status]': statusSelect.value,
        }).toString();

        fetch(`{{ route('admin.policies.index') }}?${query}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.text())
        .then(html => {
            tableDiv.innerHTML = html;
        })
        .catch(err => console.error(err));
    }

    function debounce(func, delay) {
        let timer;
        return (...args) => {
            clearTimeout(timer);
            timer = setTimeout(() => func(...args), delay);
        };
    }

    const debouncedFetch = debounce(fetchData, 300);
    titleInput.addEventListener('input', debouncedFetch);
    statusSelect.addEventListener('change', fetchData);
});
</script>
@endpush
