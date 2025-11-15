@extends('layouts.admin')

@section('title', 'Create Risk')

@section('content')
<div class="p-6 space-y-6 max-w-3xl mx-auto">
    {{-- ===== Header ===== --}}
    <div class="flex items-center justify-between" data-aos="fade-up">
        <div>
            <h1 class="text-2xl font-bold text-foreground">Create New Risk</h1>
            <p class="text-sm text-muted-foreground">Define a new organizational risk including likelihood, impact, and mitigation plan.</p>
        </div>
        <a href="{{ route('admin.risks.index') }}"
           class="px-4 py-2 bg-muted text-foreground rounded-md hover:opacity-80 transition">
            ← Back
        </a>
    </div>

    {{-- ===== Form ===== --}}
    <form action="{{ route('admin.risks.store') }}" method="POST"
          class="bg-card text-card-foreground rounded-xl border border-border/60 shadow-sm p-6 space-y-5"
          data-aos="fade-up" data-aos-delay="100">
        @csrf

        {{-- Title --}}
        <div>
            <label for="title" class="block text-sm font-medium text-foreground mb-1">
                Risk Title <span class="text-destructive">*</span>
            </label>
            <input type="text" id="title" name="title" required
                   value="{{ old('title') }}"
                   placeholder="e.g., Supply chain disruption"
                   class="w-full bg-input border border-border text-foreground rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-ring/50 focus:border-ring/50 transition">
            @error('title')
                <p class="text-destructive text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Description --}}
        <div>
            <label for="description" class="block text-sm font-medium text-foreground mb-1">
                Description
            </label>
            <textarea id="description" name="description" rows="4"
                      placeholder="Describe the risk context and potential impact..."
                      class="w-full bg-input border border-border text-foreground rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-ring/50 focus:border-ring/50 transition">{{ old('description') }}</textarea>
            @error('description')
                <p class="text-destructive text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Category --}}
        <div>
            <label for="category" class="block text-sm font-medium text-foreground mb-1">
                Category <span class="text-destructive">*</span>
            </label>
            <select id="category" name="category" required
                    class="w-full bg-input border border-border text-foreground rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-ring/50 focus:border-ring/50 transition">
                <option value="">Select category</option>
                @foreach (['Operational', 'Financial', 'IT', 'Strategic', 'Compliance'] as $option)
                    <option value="{{ $option }}" {{ old('category') === $option ? 'selected' : '' }}>
                        {{ $option }}
                    </option>
                @endforeach
            </select>
            @error('category')
                <p class="text-destructive text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Likelihood & Impact --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="likelihood" class="block text-sm font-medium text-foreground mb-1">
                    Likelihood (1-5) <span class="text-destructive">*</span>
                </label>
                <input type="number" min="1" max="5" id="likelihood" name="likelihood" required
                       value="{{ old('likelihood', 3) }}"
                       class="w-full bg-input border border-border text-foreground rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-ring/50 focus:border-ring/50 transition">
                @error('likelihood')
                    <p class="text-destructive text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="impact" class="block text-sm font-medium text-foreground mb-1">
                    Impact (1-5) <span class="text-destructive">*</span>
                </label>
                <input type="number" min="1" max="5" id="impact" name="impact" required
                       value="{{ old('impact', 3) }}"
                       class="w-full bg-input border border-border text-foreground rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-ring/50 focus:border-ring/50 transition">
                @error('impact')
                    <p class="text-destructive text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Mitigation Plan --}}
        <div>
            <label for="mitigation_plan" class="block text-sm font-medium text-foreground mb-1">
                Mitigation Plan
            </label>
            <textarea id="mitigation_plan" name="mitigation_plan" rows="3"
                      placeholder="Outline mitigation actions..."
                      class="w-full bg-input border border-border text-foreground rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-ring/50 focus:border-ring/50 transition">{{ old('mitigation_plan') }}</textarea>
            @error('mitigation_plan')
                <p class="text-destructive text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Status & Due Date --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="status" class="block text-sm font-medium text-foreground mb-1">
                    Status <span class="text-destructive">*</span>
                </label>
                <select id="status" name="status" required
                        class="w-full bg-input border border-border text-foreground rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-ring/50 focus:border-ring/50 transition">
                    <option value="open" {{ old('status') === 'open' ? 'selected' : '' }}>Open</option>
                    <option value="mitigating" {{ old('status') === 'mitigating' ? 'selected' : '' }}>Mitigating</option>
                    <option value="closed" {{ old('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
                @error('status')
                    <p class="text-destructive text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="treatment_due_at" class="block text-sm font-medium text-foreground mb-1">
                    Treatment Due Date
                </label>
                <input type="date" id="treatment_due_at" name="treatment_due_at"
                       value="{{ old('treatment_due_at') }}"
                       class="w-full bg-input border border-border text-foreground rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-ring/50 focus:border-ring/50 transition">
                @error('treatment_due_at')
                    <p class="text-destructive text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Submit Button --}}
        <div class="pt-4">
            <button type="submit"
                    class="w-full bg-foreground text-background font-semibold py-2.5 rounded-md hover:opacity-90 focus:ring-2 focus:ring-ring/50 transition">
                Create Risk
            </button>
        </div>
    </form>
</div>
@endsection
