@extends('layouts.admin')

@section('title', 'Edit Mitigation')

@section('content')
<div class="p-6 space-y-6 max-w-3xl mx-auto">
    <div class="flex items-center justify-between" data-aos="fade-up">
        <div>
            <h1 class="text-2xl font-bold text-foreground">Edit Mitigation</h1>
            <p class="text-sm text-muted-foreground">Update progress or ownership for this mitigation action.</p>
        </div>
        <a href="{{ route('admin.mitigations.show', $mitigation) }}" class="px-4 py-2 bg-muted text-foreground rounded-md text-sm hover:opacity-80 transition">← Back</a>
    </div>

    <form action="{{ route('admin.mitigations.update', $mitigation) }}" method="POST" class="bg-card border border-border/60 rounded-xl shadow-sm p-6 space-y-5" data-aos="fade-up" data-aos-delay="100">
        @csrf
        @method('PUT')
        <div>
            <label for="title" class="block text-sm font-medium text-foreground mb-1">Action Title</label>
            <input type="text" id="title" name="title" value="{{ old('title', $mitigation->title) }}" required class="w-full bg-input border border-border text-foreground rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-ring/50 focus:border-ring/50 transition">
        </div>
        <div>
            <label for="risk_id" class="block text-sm font-medium text-foreground mb-1">Associated Risk</label>
            <select id="risk_id" name="risk_id" required class="w-full bg-input border border-border text-foreground rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-ring/50 focus:border-ring/50 transition">
                @foreach($risks as $risk)
                    <option value="{{ $risk->id }}" {{ old('risk_id', $mitigation->risk_id) == $risk->id ? 'selected' : '' }}>{{ $risk->title }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="description" class="block text-sm font-medium text-foreground mb-1">Description</label>
            <textarea id="description" name="description" rows="4" class="w-full bg-input border border-border text-foreground rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-ring/50 focus:border-ring/50 transition">{{ old('description', $mitigation->description) }}</textarea>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="due_date" class="block text-sm font-medium text-foreground mb-1">Due Date</label>
                <input type="date" id="due_date" name="due_date" value="{{ old('due_date', optional($mitigation->due_date)->format('Y-m-d')) }}" class="w-full bg-input border border-border text-foreground rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-ring/50 focus:border-ring/50 transition">
            </div>
            <div>
                <label for="status" class="block text-sm font-medium text-foreground mb-1">Status</label>
                <select id="status" name="status" class="w-full bg-input border border-border text-foreground rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-ring/50 focus:border-ring/50 transition">
                    @foreach(['planned' => 'Planned', 'in_progress' => 'In Progress', 'completed' => 'Completed'] as $value => $label)
                        <option value="{{ $value }}" {{ old('status', $mitigation->status) === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="pt-4">
            <button type="submit" class="w-full bg-foreground text-background font-semibold py-2.5 rounded-md hover:opacity-90 transition">Save Changes</button>
        </div>
    </form>
</div>
@endsection
