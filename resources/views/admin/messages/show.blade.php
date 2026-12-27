<x-admin.layout title="Detail Pesan">
    <a href="{{ route('admin.messages.index') }}" class="text-sm font-medium text-accent hover:underline">&larr; Kembali ke pesan</a>

    <div class="mt-4 max-w-2xl rounded-box border border-line bg-surface p-6 sm:p-8">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold">{{ $message->name }}</h1>
                <p class="mt-1 text-sm text-muted">
                    {{ $message->contact }} &middot;
                    <time datetime="{{ $message->created_at->toIso8601String() }}">{{ $message->created_at->translatedFormat('d F Y, H:i') }}</time>
                </p>
            </div>
            @unless ($message->is_read)
                <span class="rounded-full border border-accent px-3 py-1 text-xs font-semibold text-accent">Belum dibaca</span>
            @endunless
        </div>

        <p class="mt-6 whitespace-pre-line leading-relaxed text-ink">{{ $message->body }}</p>

        <div class="mt-8 flex flex-wrap gap-3 border-t border-line pt-6">
            <form method="POST" action="{{ route('admin.messages.read', $message) }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-secondary">
                    {{ $message->is_read ? 'Tandai belum dibaca' : 'Tandai sudah dibaca' }}
                </button>
            </form>
            <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" data-confirm-delete="pesan">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus pesan</button>
            </form>
        </div>
    </div>
</x-admin.layout>
