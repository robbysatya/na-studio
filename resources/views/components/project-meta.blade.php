@props(['project', 'compact' => false])

@if ($project->service || $project->location || $project->year || $project->area_m2 || $project->client_name)
    <div class="{{ $compact ? 'mt-2 flex flex-wrap gap-x-3 gap-y-1 text-xs font-medium text-muted' : 'mt-4 flex flex-wrap gap-x-6 gap-y-2 text-sm text-muted' }}">
        @if ($project->service)
            <span>{{ $project->service }}</span>
        @endif
        @if ($project->location)
            <span>{{ $project->location }}</span>
        @endif
        @if ($project->year)
            <span>{{ $project->year }}</span>
        @endif
        @if ($project->area_m2)
            <span>{{ str_replace('.', ',', (string) $project->area_m2) }} m&sup2;</span>
        @endif
        @if ($project->client_name)
            <span>Klien: {{ $project->client_name }}</span>
        @endif
    </div>
@endif
