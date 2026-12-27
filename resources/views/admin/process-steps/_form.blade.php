<form
    method="POST"
    action="{{ $action }}"
    class="max-w-2xl rounded-box border border-line bg-surface p-6 sm:p-8"
>
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div>
        <label class="label" for="title">Judul langkah</label>
        <input class="input" id="title" name="title" type="text" value="{{ old('title', $step->title ?? '') }}" required maxlength="150">
        @error('title')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="mt-5">
        <label class="label" for="description">Penjelasan <span class="font-normal text-muted">(opsional)</span></label>
        <textarea class="textarea" id="description" name="description" maxlength="1000" rows="3">{{ old('description', $step->description ?? '') }}</textarea>
        @error('description')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="mt-5 max-w-32">
        <label class="label" for="sort_order">Urutan tampil</label>
        <input class="input" id="sort_order" name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order', $step->sort_order ?? 0) }}">
        @error('sort_order')
            <p class="field-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="mt-8 flex flex-wrap gap-3">
        <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
        <a href="{{ route('admin.processSteps.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
