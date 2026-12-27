<x-admin.layout title="Tambah Proyek">
    <a href="{{ route('admin.projects.index') }}" class="text-sm font-medium text-accent hover:underline">&larr; Kembali ke proyek</a>
    <h1 class="mt-4 text-3xl font-semibold">Tambah Proyek</h1>
    <p class="mb-8 mt-2 text-muted">Isi detail proyek, lalu unggah satu sampai delapan foto. Foto pertama menjadi sampul dan semua tampil di bagian Portofolio situs.</p>

    @include('admin.projects._form', [
        'action' => route('admin.projects.store'),
        'method' => 'POST',
        'submitLabel' => 'Simpan Proyek',
        'project' => null,
    ])
</x-admin.layout>
