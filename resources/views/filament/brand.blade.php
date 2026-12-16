@php
    $user = auth()->user();
    $farmName = $user?->currentFarm?->name
        ?? $user?->farm?->name
        ?? filament()->getTenant()?->name;
@endphp

<div style="display: flex; flex-direction: column; align-items: flex-start; justify-content: center; line-height: 1.2;">
    <span class="text-md font-bold tracking-tight text-gray-950 dark:text-white" style="display: block;">
        {{ config('app.name') }}
    </span>

    @if (filled($farmName))
        <span class="text-xs font-medium text-gray-500 dark:text-gray-400 truncate max-w-[200px]" style="display: block; margin-top: 2px;">
            {{ $farmName }}
        </span>
    @endif
</div>
