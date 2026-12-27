<x-admin.layout title="Ubah Langkah Proses">
    <a href="{{ route('admin.processSteps.index') }}" class="text-sm font-medium text-accent hover:underline">&larr; Kembali ke proses</a>
    <h1 class="mt-4 text-3xl font-semibold">Ubah Langkah Proses</h1>
    <p class="mb-8 mt-2 text-muted">{{ $step->title }}</p>

    @include('admin.process-steps._form', [
        'action' => route('admin.processSteps.update', $step),
        'method' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
        'step' => $step,
    ])
</x-admin.layout>
