<x-admin.layout title="Proses">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-semibold">Proses</h1>
            <p class="mt-2 text-muted">Langkah kerja NA Studio yang tampil di situs. Bagian proses hanya muncul di situs bila ada langkah di sini.</p>
        </div>
        <a href="{{ route('admin.processSteps.create') }}" class="btn btn-primary">Tambah Langkah</a>
    </div>

    @if ($steps->isEmpty())
        <p class="mt-8 max-w-xl rounded-box border border-line bg-surface px-5 py-6 text-sm text-muted">
            Belum ada langkah proses. Selama kosong, bagian Proses tidak ditampilkan di situs. Tambahkan langkah kerja Anda agar calon klien tahu alurnya.
        </p>
    @else
        <ol class="mt-8 divide-y divide-line rounded-box border border-line bg-surface">
            @foreach ($steps as $index => $step)
                <li class="flex flex-wrap items-center gap-x-4 gap-y-2 px-5 py-4">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-line font-display text-sm font-bold text-accent">
                        {{ $index + 1 }}
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="font-semibold text-ink">{{ $step->title }}</span>
                        @if ($step->description)
                            <span class="mt-0.5 block text-sm text-muted">{{ $step->description }}</span>
                        @endif
                    </span>
                    <span class="shrink-0 text-xs text-muted">Urutan {{ $step->sort_order }}</span>
                    <div class="flex shrink-0 gap-2">
                        <a href="{{ route('admin.processSteps.edit', $step) }}" class="btn btn-secondary min-h-11 px-3 py-1.5 text-xs">Ubah</a>
                        <form method="POST" action="{{ route('admin.processSteps.destroy', $step) }}" data-confirm-delete="langkah proses">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger min-h-11 px-3 py-1.5 text-xs">Hapus</button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ol>
    @endif
</x-admin.layout>
