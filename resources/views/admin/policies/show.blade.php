@extends('layouts.admin')

@section('title', $policy->title . ' — Policy Details')

@section('content')
<div class="p-6 space-y-8">
    {{-- ===== Header ===== --}}
    <div class="flex justify-between items-center" data-aos="fade-up">
        <div>
            <h1 class="text-2xl font-bold text-foreground">{{ $policy->title }}</h1>
            <p class="text-muted-foreground text-sm">Detailed information about this policy</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.policies.edit', $policy) }}"
               class="bg-foreground text-background px-4 py-2 rounded-md text-sm hover:opacity-90 transition">
                Edit
            </a>
            <form action="{{ route('admin.policies.destroy', $policy) }}" method="POST"
                  onsubmit="return confirm('Are you sure you want to delete this policy?');">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="bg-destructive text-destructive-foreground px-4 py-2 rounded-md text-sm hover:opacity-90 transition">
                    Delete
                </button>
            </form>
        </div>
    </div>

    {{-- ===== Policy Details Card ===== --}}
    <div class="bg-card text-card-foreground border border-border/60 rounded-lg p-6 shadow-sm" data-aos="fade-up" data-aos-delay="100">
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <h2 class="text-lg font-semibold mb-2">General Info</h2>
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-muted-foreground">Title:</dt>
                        <dd class="text-foreground font-medium">{{ $policy->title }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-muted-foreground">Category:</dt>
                        <dd class="text-foreground font-medium">{{ $policy->category ?? '—' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-muted-foreground">Status:</dt>
                        <dd>
                            @php
                                $statusStyles = [
                                    'draft' => 'bg-yellow-500/20 text-yellow-500',
                                    'under_review' => 'bg-amber-500/20 text-amber-500',
                                    'approved' => 'bg-emerald-500/20 text-emerald-500',
                                    'published' => 'bg-blue-500/20 text-blue-500',
                                ];
                            @endphp
                            <span class="px-2 py-1 text-xs rounded-full {{ $statusStyles[$policy->status] ?? 'bg-gray-500/20 text-gray-400' }}">
                                {{ ucwords(str_replace('_', ' ', $policy->status)) }}
                            </span>
                        </dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-muted-foreground">Created:</dt>
                        <dd class="text-foreground">{{ $policy->created_at->format('M d, Y') }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-muted-foreground">Last Updated:</dt>
                        <dd class="text-foreground">{{ $policy->updated_at->diffForHumans() }}</dd>
                    </div>
                </dl>
            </div>

            <div class="space-y-4">
                <h2 class="text-lg font-semibold mb-2">Description</h2>
                <p class="text-sm text-foreground leading-relaxed whitespace-pre-line">
                    {{ $policy->description ?: 'No description provided for this policy.' }}
                </p>

                @if($policy->document_path)
                    <a href="{{ route('admin.policies.download', $policy) }}"
                       class="inline-flex items-center gap-2 text-sm text-accent hover:underline">
                        <span class="material-symbols-outlined text-base">download</span>
                        Download evidence document
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- ===== Back Button ===== --}}
    <div class="pt-4">
        <a href="{{ route('admin.policies.index') }}"
           class="inline-flex items-center text-accent hover:underline text-sm">
            ← Back to Policies
        </a>
    </div>
</div>
@endsection
