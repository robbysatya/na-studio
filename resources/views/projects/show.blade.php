<x-layout
    :title="$project->title.' | NA Studio'"
    :description="($project->description ?? 'Proyek '.$project->title).' | NA Studio'"
    :section-base="route('home')"
>
    @php($gallery = $project->gallery())

    <section class="mx-auto max-w-6xl px-5 py-10 lg:px-8 lg:py-16">
        <a href="{{ route('home').'#portofolio' }}" class="inline-flex min-h-11 items-center text-sm font-medium text-accent hover:underline">&larr; Kembali ke portofolio</a>

        <div class="mt-8 grid gap-10 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-7">
                <div data-project-gallery>
                    @if ($gallery !== [])
                        <img
                            data-gallery-main
                            src="{{ \Illuminate\Support\Facades\Storage::url($gallery[0]['path']) }}"
                            alt="Foto 1 proyek {{ $project->title }}"
                            width="{{ $gallery[0]['width'] ?? 1200 }}"
                            height="{{ $gallery[0]['height'] ?? 900 }}"
                            fetchpriority="high"
                            class="aspect-[4/3] w-full rounded-box border border-line bg-surface object-cover"
                        >

                        @if (count($gallery) > 1)
                            <p id="gallery-label" class="sr-only">Pilih foto proyek</p>
                            <div role="group" aria-labelledby="gallery-label" class="mt-4 flex flex-wrap gap-3">
                                @foreach ($gallery as $index => $image)
                                    <button
                                        type="button"
                                        data-gallery-thumb
                                        data-full-src="{{ \Illuminate\Support\Facades\Storage::url($image['path']) }}"
                                        data-full-alt="Foto {{ $index + 1 }} proyek {{ $project->title }}"
                                        data-full-width="{{ $image['width'] ?? 1200 }}"
                                        data-full-height="{{ $image['height'] ?? 900 }}"
                                        aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                                        aria-label="Tampilkan foto {{ $index + 1 }}"
                                        class="rounded-box border border-line p-1 hover:border-accent"
                                    >
                                        <img
                                            src="{{ \Illuminate\Support\Facades\Storage::url($image['path']) }}"
                                            alt=""
                                            width="{{ $image['width'] ?? 1200 }}"
                                            height="{{ $image['height'] ?? 900 }}"
                                            loading="lazy"
                                            class="h-16 w-20 rounded-box object-cover"
                                        >
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    @endif
                </div>
            </div>

            <div class="lg:col-span-5">
                <p class="text-sm font-medium text-muted">Portofolio NA Studio</p>
                <h1 class="mt-2 text-3xl font-semibold sm:text-4xl">{{ $project->title }}</h1>
                <x-project-meta :project="$project" />

                @if ($project->description)
                    <p class="mt-6 leading-relaxed text-muted">{{ $project->description }}</p>
                @endif

                @if ($project->link_url)
                    <a href="{{ $project->link_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary mt-8">Buka tautan proyek</a>
                @endif

                <div class="mt-8 border-t border-line pt-6">
                    <p class="text-sm text-muted">Butuh desain atau izin seperti proyek ini?</p>
                    <a href="{{ route('home').'#kontak' }}" class="btn btn-primary mt-4">Konsultasi Gratis</a>
                </div>
            </div>
        </div>
    </section>
</x-layout>
