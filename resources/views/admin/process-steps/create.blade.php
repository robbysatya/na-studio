<x-admin.layout title="Tambah Langkah Proses">
    <a href="{{ route('admin.processSteps.index') }}" class="text-sm font-medium text-accent hover:underline">&larr; Kembali ke proses</a>
    <h1 class="mt-4 text-3xl font-semibold">Tambah Langkah Proses</h1>
    <p class="mb-8 mt-2 text-muted">Langkah akan tampil berurutan di bagian Proses situs.</p>

    @include('admin.process-steps._form', [
        'action' => route('admin.processSteps.store'),
        'method' => 'POST',
        'submitLabel' => 'Simpan Langkah',
        'step' => null,
    ])
</x-admin.layout>
