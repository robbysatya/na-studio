<form
    method="POST"
    action="{{ $action }}"
    enctype="multipart/form-data"
    class="max-w-2xl rounded-box border border-line bg-surface p-6 sm:p-8"
>
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div>
        <label class="label" for="title">Judul proyek</label>
        <input class="input" id="title" name="title" type="text" value="{{ old('title', $project->title ?? '') }}" required maxlength="150">
        @error('title')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="mt-5 grid gap-5 sm:grid-cols-2">
        <div>
            <label class="label" for="client_name">Nama klien <span class="font-normal text-muted">(opsional)</span></label>
            <input class="input" id="client_name" name="client_name" type="text" value="{{ old('client_name', $project->client_name ?? '') }}" maxlength="120" autocomplete="off">
            @error('client_name')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="label" for="service">Jenis layanan <span class="font-normal text-muted">(opsional)</span></label>
            <select class="input" id="service" name="service">
                <option value="">Pilih layanan</option>
                @foreach (\App\Models\Project::SERVICES as $service)
                    <option value="{{ $service }}" @selected(old('service', $project->service ?? '') === $service)>{{ $service }}</option>
                @endforeach
            </select>
            @error('service')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="mt-5 grid gap-5 sm:grid-cols-2">
        <div>
            <label class="label" for="location">Lokasi <span class="font-normal text-muted">(opsional)</span></label>
            <input class="input" id="location" name="location" type="text" value="{{ old('location', $project->location ?? '') }}" maxlength="120" autocomplete="off">
            @error('location')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="label" for="year">Tahun <span class="font-normal text-muted">(opsional)</span></label>
            <input class="input" id="year" name="year" type="number" min="1900" max="{{ now()->year + 1 }}" value="{{ old('year', $project->year ?? '') }}" inputmode="numeric">
            @error('year')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="label" for="area_m2">Luas bangunan <span class="font-normal text-muted">(opsional)</span></label>
            <div class="flex items-center gap-2">
                <input class="input" id="area_m2" name="area_m2" type="number" min="0" max="1000000" step="0.01" value="{{ old('area_m2', $project->area_m2 ?? '') }}" inputmode="decimal">
                <span class="shrink-0 text-sm text-muted">m&sup2;</span>
            </div>
            @error('area_m2')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="label" for="link_url">Tautan proyek <span class="font-normal text-muted">(opsional)</span></label>
            <input class="input" id="link_url" name="link_url" type="url" value="{{ old('link_url', $project->link_url ?? '') }}" maxlength="255" placeholder="https://..." autocomplete="off">
            @error('link_url')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="mt-5">
        <label class="label" for="description">Deskripsi <span class="font-normal text-muted">(opsional)</span></label>
        <textarea class="textarea" id="description" name="description" maxlength="1000" rows="3">{{ old('description', $project->description ?? '') }}</textarea>
        @error('description')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="mt-5">
        <label class="label" for="images">Foto proyek</label>
        <input class="input" id="images" name="images[]" type="file" accept="image/jpeg,image/png,image/webp" multiple data-gallery-input {{ isset($project) ? '' : 'required' }}>
        <p class="mt-2 text-xs text-muted">Pilih 1 sampai 8 foto. Format JPEG, PNG, atau WebP. Maksimal 5 MB per foto.</p>
        @error('images')
            <p class="field-error">{{ $message }}</p>
        @enderror
        @error('images.*')
            <p class="field-error">{{ $message }}</p>
        @enderror

        <div data-gallery-previews class="mt-4 grid grid-cols-3 gap-3 sm:grid-cols-4"></div>

        @if (isset($project) && $project->gallery() !== [])
            <p class="mt-6 text-sm font-semibold text-ink">Foto tersimpan</p>
            <div class="mt-3 space-y-3">
                @foreach ($project->gallery() as $index => $image)
                    <div class="flex items-center gap-3 rounded-box border border-line p-3">
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::url($image['path']) }}"
                            alt="Foto {{ $index + 1 }} proyek {{ $project->title }}"
                            width="{{ $image['width'] ?? 1200 }}"
                            height="{{ $image['height'] ?? 900 }}"
                            class="h-16 w-20 shrink-0 rounded-box border border-line object-cover"
                        >
                        <label class="flex min-h-11 flex-1 items-center gap-2 text-sm text-ink">
                            <input type="checkbox" name="remove_images[]" value="{{ $image['path'] }}" class="h-4 w-4 accent-[var(--color-accent)]">
                            Hapus foto {{ $index + 1 }}{{ $index === 0 ? ' (sampul)' : '' }}
                        </label>
                    </div>
                @endforeach
            </div>
            @error('remove_images')
                <p class="field-error">{{ $message }}</p>
            @enderror
            @error('remove_images.*')
                <p class="field-error">{{ $message }}</p>
            @enderror
        @endif
    </div>

    <div class="mt-5 flex flex-wrap gap-6">
        <div>
            <label class="label" for="sort_order">Urutan tampil</label>
            <input class="input w-28" id="sort_order" name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order', $project->sort_order ?? 0) }}">
            @error('sort_order')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <label class="flex min-h-11 items-center gap-2 self-end text-sm font-medium text-ink">
            <input
                type="checkbox"
                name="is_published"
                value="1"
                class="h-4 w-4 accent-[var(--color-accent)]"
                @checked(old('is_published', $project->is_published ?? true))
            >
            Tampilkan di situs
        </label>
    </div>

    <div class="mt-8 flex flex-wrap gap-3">
        <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
        <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
