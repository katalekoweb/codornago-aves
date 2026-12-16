@php
    $user = auth()->user();
    $farm = null;

    if ($user) {
        $farm = $user->currentFarm
            ?? $user->farm
            ?? $user->farms?->first();
    }

    if (! $farm && session()->has('farm_id')) {
        $farm = \App\Models\Farm::find(session('farm_id'));
    }

    if (! $farm && function_exists('filament')) {
        $farm = filament()->getTenant();
    }

    $farmName = $farm?->name;
@endphp

<div style="display: inline-flex; flex-direction: column; align-items: flex-start; justify-content: center; line-height: 1.25; overflow: visible;">
    <span style="display: block; font-size: 15px; font-weight: 700; color: inherit; white-space: nowrap;">
        {{ config('app.name') }}
    </span>

    @if (filled($farmName))
        <span style="display: block; font-size: 12px; font-weight: 500; color: #d97706; margin-top: 2px; white-space: nowrap;">
            {{ $farmName }}
        </span>
    @endif
</div>
