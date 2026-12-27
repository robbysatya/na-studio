<x-admin.layout title="Proyek">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-semibold">Proyek</h1>
            <p class="mt-2 text-muted">Foto proyek yang tampil di bagian Portofolio situs.</p>
        </div>
        <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">Tambah Proyek</a>
    </div>

    @if ($projects->isEmpty())
        <p class="mt-8 max-w-xl rounded-box border border-line bg-surface px-5 py-6 text-sm text-muted">
            Belum ada proyek. Tambahkan foto proyek pertama supaya bagian Portofolio di situs terisi.
        </p>
    @else
        <div class="mt-8 overflow-x-auto rounded-box border border-line bg-surface">
            <table class="w-full min-w-[36rem] text-left text-sm">
                <thead>
                    <tr class="border-b border-line text-xs font-semibold uppercase tracking-wide text-muted">
                        <th scope="col" class="px-5 py-3">Foto</th>
                        <th scope="col" class="px-5 py-3">Judul</th>
                        <th scope="col" class="px-5 py-3">Urutan</th>
                        <th scope="col" class="px-5 py-3">Status</th>
                        <th scope="col" class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach ($projects as $project)
                        <tr>
                            <td class="px-5 py-3">
                                <img
                                    src="{{ \Illuminate\Support\Facades\Storage::url($project->image_path) }}"
                                    alt=""
                                    width="{{ $project->image_width ?? 1200 }}"
                                    height="{{ $project->image_height ?? 900 }}"
                                    class="h-12 w-16 rounded-box border border-line object-cover"
                                >
                            </td>
                            <td class="px-5 py-3">
                                <span class="font-semibold text-ink">{{ $project->title }}</span>
                                @if ($project->description)
                                    <span class="mt-0.5 block max-w-xs truncate text-xs text-muted">{{ $project->description }}</span>
                                @endif
                                @if ($project->service || $project->year)
                                    <div class="mt-0.5 flex flex-wrap gap-x-2 text-xs text-muted">
                                        @if ($project->service)
                                            <span>{{ $project->service }}</span>
                                        @endif
                                        @if ($project->year)
                                            <span>{{ $project->year }}</span>
                                        @endif
                                    </div>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-muted">{{ $project->sort_order }}</td>
                            <td class="px-5 py-3">
                                @if ($project->is_published)
                                    <span class="rounded-full border border-accent px-2 py-0.5 text-xs font-semibold text-accent">Terbit</span>
                                @else
                                    <span class="rounded-full border border-line px-2 py-0.5 text-xs font-semibold text-muted">Draft</span>
                                @endif
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.projects.edit', $project) }}" class="btn btn-secondary min-h-11 px-3 py-1.5 text-xs">Ubah</a>
                                    <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" data-confirm-delete="proyek">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger min-h-11 px-3 py-1.5 text-xs">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-admin.layout>
