@extends('layouts.admin')

@section('title', 'Edit Framework — ' . $framework->name)

@section('content')
<div class="p-6 space-y-6 max-w-3xl mx-auto">
    <div class="flex items-center justify-between" data-aos="fade-up">
        <div>
            <h1 class="text-2xl font-bold text-foreground">Edit Framework</h1>
            <p class="text-sm text-muted-foreground">Keep framework metadata up to date.</p>
        </div>
        <a href="{{ route('admin.frameworks.show', $framework) }}" class="px-4 py-2 bg-muted text-foreground rounded-md text-sm hover:opacity-80 transition">← Back</a>
    </div>

    <form action="{{ route('admin.frameworks.update', $framework) }}" method="POST" class="bg-card border border-border/60 rounded-xl shadow-sm p-6 space-y-5" data-aos="fade-up" data-aos-delay="100">
        @csrf
        @method('PUT')
        <div>
            <label for="name" class="block text-sm font-medium text-foreground mb-1">Framework Name</label>
            <input type="text" id="name" name="name" value="{{ old('name', $framework->name) }}" required class="w-full bg-input border border-border text-foreground rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-ring/50 focus:border-ring/50 transition">
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="version" class="block text-sm font-medium text-foreground mb-1">Version</label>
                <input type="text" id="version" name="version" value="{{ old('version', $framework->version) }}" class="w-full bg-input border border-border text-foreground rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-ring/50 focus:border-ring/50 transition">
            </div>
            <div>
                <label for="published_at" class="block text-sm font-medium text-foreground mb-1">Published Date</label>
                <input type="date" id="published_at" name="published_at" value="{{ old('published_at', optional($framework->published_at)->format('Y-m-d')) }}" class="w-full bg-input border border-border text-foreground rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-ring/50 focus:border-ring/50 transition">
            </div>
        </div>
        <div>
            <label for="slug" class="block text-sm font-medium text-foreground mb-1">Identifier</label>
            <input type="text" id="slug" name="slug" value="{{ old('slug', $framework->slug) }}" class="w-full bg-input border border-border text-foreground rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-ring/50 focus:border-ring/50 transition">
        </div>
        <div>
            <label for="description" class="block text-sm font-medium text-foreground mb-1">Description</label>
            <textarea id="description" name="description" rows="4" class="w-full bg-input border border-border text-foreground rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-ring/50 focus:border-ring/50 transition">{{ old('description', $framework->description) }}</textarea>
        </div>
        <div class="pt-4">
            <button type="submit" class="w-full bg-foreground text-background font-semibold py-2.5 rounded-md hover:opacity-90 transition">Update Framework</button>
        </div>
    </form>
</div>
@endsection
