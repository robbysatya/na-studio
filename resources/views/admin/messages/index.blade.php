<x-admin.layout title="Pesan">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-semibold">Pesan</h1>
            <p class="mt-2 text-muted">Pesan yang masuk lewat formulir kontak di situs.</p>
        </div>
        <nav aria-label="Saringan pesan" class="flex gap-2">
            <a href="{{ route('admin.messages.index') }}" class="btn btn-secondary {{ $status === null ? 'font-semibold' : '' }}" @if ($status === null) aria-current="page" @endif>Semua</a>
            <a href="{{ route('admin.messages.index', ['status' => 'unread']) }}" class="btn btn-secondary {{ $status === 'unread' ? 'font-semibold' : '' }}" @if ($status === 'unread') aria-current="page" @endif>Belum dibaca</a>
        </nav>
    </div>

    @if ($messages->isEmpty())
        <p class="mt-8 max-w-xl rounded-box border border-line bg-surface px-5 py-6 text-sm text-muted">
            @if ($status === 'unread')
                Tidak ada pesan yang belum dibaca. Semua pesan sudah pernah dilihat.
            @else
                Belum ada pesan masuk. Pesan dari formulir kontak di situs akan muncul di sini.
            @endif
        </p>
    @else
        <ul class="mt-8 divide-y divide-line rounded-box border border-line bg-surface">
            @foreach ($messages as $message)
                <li class="flex flex-wrap items-center gap-x-4 gap-y-2 px-5 py-4">
                    <a href="{{ route('admin.messages.show', $message) }}" class="min-w-0 flex-1">
                        <span class="flex flex-wrap items-center gap-2">
                            <span class="font-semibold text-ink">{{ $message->name }}</span>
                            <span class="text-sm text-muted">{{ $message->contact }}</span>
                            @unless ($message->is_read)
                                <span class="rounded-full border border-accent px-2 py-0.5 text-xs font-semibold text-accent">Belum dibaca</span>
                            @endunless
                        </span>
                        <span class="mt-1 block truncate text-sm text-muted">{{ $message->body }}</span>
                    </a>
                    <time class="shrink-0 text-xs text-muted" datetime="{{ $message->created_at->toIso8601String() }}">
                        {{ $message->created_at->translatedFormat('d M Y, H:i') }}
                    </time>
                    <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" class="shrink-0" data-confirm-delete="pesan">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger min-h-11 px-3 py-1.5 text-xs">Hapus</button>
                    </form>
                </li>
            @endforeach
        </ul>

        <div class="mt-6">
            {{ $messages->links() }}
        </div>
    @endif
</x-admin.layout>
