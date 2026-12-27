<x-admin.layout title="Ubah Proyek">
    <a href="{{ route('admin.projects.index') }}" class="text-sm font-medium text-accent hover:underline">&larr; Kembali ke proyek</a>
    <h1 class="mt-4 text-3xl font-semibold">Ubah Proyek</h1>
    <p class="mb-8 mt-2 text-muted">{{ $project->title }}</p>

    @include('admin.projects._form', [
        'action' => route('admin.projects.update', $project),
        'method' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
        'project' => $project,
    ])
</x-admin.layout>
