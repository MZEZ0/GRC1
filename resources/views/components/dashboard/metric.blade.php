@props([
    'title',
    'value',
    'subtitle' => null,
    'icon' => 'insights',
])

<div class="bg-card border border-border/60 rounded-xl p-5 shadow-sm flex flex-col gap-2">
    <div class="flex items-center justify-between">
        <p class="text-sm text-muted-foreground">{{ $title }}</p>
        <span class="material-symbols-outlined text-muted-foreground">{{ $icon }}</span>
    </div>
    <p class="text-3xl font-semibold text-foreground">{{ $value }}</p>
    @if($subtitle)
        <p class="text-xs text-muted-foreground">{{ $subtitle }}</p>
    @endif
</div>
