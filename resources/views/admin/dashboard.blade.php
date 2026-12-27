<x-admin.layout title="Ringkasan">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-semibold">Ringkasan</h1>
            <p class="mt-2 text-muted">Kondisi konten situs NA Studio hari ini.</p>
        </div>
        <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">Tambah Proyek</a>
    </div>

    <div class="mt-8 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-box border border-line bg-surface p-5">
            <p class="text-sm font-semibold text-muted">Pesan belum dibaca</p>
            <p class="mt-2 font-display text-3xl font-bold text-ink">{{ $unreadCount }}</p>
            <a href="{{ route('admin.messages.index', ['status' => 'unread']) }}" class="mt-1 inline-flex min-h-11 items-center text-sm font-medium text-accent hover:underline">Lihat pesan</a>
        </div>
        <div class="rounded-box border border-line bg-surface p-5">
            <p class="text-sm font-semibold text-muted">Total pesan</p>
            <p class="mt-2 font-display text-3xl font-bold text-ink">{{ $messageCount }}</p>
            <a href="{{ route('admin.messages.index') }}" class="mt-1 inline-flex min-h-11 items-center text-sm font-medium text-accent hover:underline">Buka kotak masuk</a>
        </div>
        <div class="rounded-box border border-line bg-surface p-5">
            <p class="text-sm font-semibold text-muted">Proyek (terbit / total)</p>
            <p class="mt-2 font-display text-3xl font-bold text-ink">{{ $publishedCount }}<span class="text-lg font-semibold text-muted"> / {{ $projectCount }}</span></p>
            <a href="{{ route('admin.projects.index') }}" class="mt-1 inline-flex min-h-11 items-center text-sm font-medium text-accent hover:underline">Kelola proyek</a>
        </div>
        <div class="rounded-box border border-line bg-surface p-5">
            <p class="text-sm font-semibold text-muted">Langkah proses</p>
            <p class="mt-2 font-display text-3xl font-bold text-ink">{{ $stepCount }}</p>
            <a href="{{ route('admin.processSteps.index') }}" class="mt-1 inline-flex min-h-11 items-center text-sm font-medium text-accent hover:underline">Kelola proses</a>
        </div>
    </div>

    <section class="mt-10">
        <div class="flex items-center justify-between gap-4">
            <h2 class="text-xl font-semibold">Pesan terbaru</h2>
            <a href="{{ route('admin.messages.index') }}" class="inline-flex min-h-11 items-center text-sm font-medium text-accent hover:underline">Semua pesan</a>
        </div>

        @if ($latestMessages->isEmpty())
            <p class="mt-4 max-w-xl rounded-box border border-line bg-surface px-5 py-6 text-sm text-muted">
                Belum ada pesan masuk. Pesan dari formulir kontak di situs akan muncul di sini.
            </p>
        @else
            <ul class="mt-4 divide-y divide-line rounded-box border border-line bg-surface">
                @foreach ($latestMessages as $message)
                    <li>
                        <a href="{{ route('admin.messages.show', $message) }}" class="flex items-center gap-4 px-5 py-4 hover:bg-page">
                            <span class="min-w-0 flex-1">
                                <span class="flex items-center gap-2">
                                    <span class="truncate font-semibold text-ink">{{ $message->name }}</span>
                                    @unless ($message->is_read)
                                        <span class="shrink-0 rounded-full border border-accent px-2 py-0.5 text-xs font-semibold text-accent">Belum dibaca</span>
                                    @endunless
                                </span>
                                <span class="mt-1 block truncate text-sm text-muted">{{ $message->body }}</span>
                            </span>
                            <time class="shrink-0 text-xs text-muted" datetime="{{ $message->created_at->toIso8601String() }}">
                                {{ $message->created_at->translatedFormat('d M Y, H:i') }}
                            </time>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</x-admin.layout>
