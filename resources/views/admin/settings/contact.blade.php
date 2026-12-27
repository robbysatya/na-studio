<x-admin.layout title="Pengaturan Kontak">
    <h1 class="text-3xl font-semibold">Pengaturan Kontak</h1>
    <p class="mt-2 max-w-2xl text-muted">
        Nomor WhatsApp dan email ini yang tampil di bagian Kontak situs. Kosongkan keduanya bila ingin kembali ke pesan "sedang dipastikan".
    </p>

    <form method="POST" action="{{ route('admin.settings.update') }}" class="mt-8 max-w-xl rounded-box border border-line bg-surface p-6 sm:p-8">
        @csrf
        @method('PATCH')

        <div>
            <label class="label" for="whatsapp">Nomor WhatsApp</label>
            <input
                class="input"
                id="whatsapp"
                name="whatsapp"
                type="text"
                inputmode="tel"
                placeholder="081234567890"
                value="{{ old('whatsapp', $whatsapp ?? '') }}"
                maxlength="30"
            >
            <p class="mt-2 text-xs text-muted">Angka saja atau dengan tanda +, tanpa spasi. Akan ditautkan ke wa.me.</p>
            @error('whatsapp')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="mt-5">
            <label class="label" for="email">Email</label>
            <input
                class="input"
                id="email"
                name="email"
                type="email"
                placeholder="nama@contoh.com"
                value="{{ old('email', $email ?? '') }}"
                maxlength="255"
            >
            @error('email')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary mt-8">Simpan Pengaturan</button>
    </form>
</x-admin.layout>
