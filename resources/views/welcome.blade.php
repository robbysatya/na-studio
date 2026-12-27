<x-layout :show-proses="$processSteps->isNotEmpty()">
    <section class="mx-auto max-w-6xl px-5 pt-14 pb-16 lg:px-8 lg:pt-24 lg:pb-24">
        <div class="grid items-center gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-7">
                <h1 class="text-4xl font-bold sm:text-5xl lg:text-[3.25rem]">
                    Dari gambar desain sampai izin bangunan, dikerjakan satu studio.
                </h1>
                <x-wave-rule class="mt-6 w-28" />
                <p class="mt-6 max-w-xl text-lg leading-relaxed text-muted">
                    NA Studio mengerjakan desain eksterior dan interior 2D/3D untuk rumah, perumahan, dan bangunan
                    lainnya, lengkap dengan RAB. Pengurusan PBG-SLF lewat SIMBG juga kami tangani.
                </p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="#kontak" class="btn btn-primary">Konsultasi Gratis</a>
                    <a href="#layanan" class="btn btn-secondary">Lihat Layanan</a>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="overflow-hidden rounded-box border border-line bg-surface">
                    <p class="bg-navy px-5 py-3 text-sm font-semibold text-on-navy">Layanan NA Studio</p>
                    <dl class="divide-y divide-line">
                        <div class="flex flex-col gap-1 px-5 py-4">
                            <dt class="text-sm font-semibold text-ink">Desain 2D/3D</dt>
                            <dd class="text-sm text-muted">Denah, tampak, potong, eksterior dan interior</dd>
                        </div>
                        <div class="flex flex-col gap-1 px-5 py-4">
                            <dt class="text-sm font-semibold text-ink">RAB</dt>
                            <dd class="text-sm text-muted">Rencana anggaran biaya terperinci</dd>
                        </div>
                        <div class="flex flex-col gap-1 px-5 py-4">
                            <dt class="text-sm font-semibold text-ink">Interior</dt>
                            <dd class="text-sm text-muted">Penataan dan desain ruangan</dd>
                        </div>
                        <div class="flex flex-col gap-1 px-5 py-4">
                            <dt class="text-sm font-semibold text-ink">PBG-SLF</dt>
                            <dd class="text-sm text-muted">Pengurusan izin lewat SIMBG</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </section>

    <section id="layanan" class="scroll-mt-20 border-t border-line">
        <div class="mx-auto max-w-6xl px-5 py-16 lg:px-8 lg:py-24">
            <h2 class="text-3xl font-semibold sm:text-4xl">Layanan</h2>
            <x-wave-rule class="mt-4 w-24" />
            <p class="mt-5 max-w-2xl text-lg text-muted">
                Empat pekerjaan yang bisa NA Studio kerjakan untuk Anda, dari gambar sampai dokumen izin.
            </p>

            <div class="mt-10 grid gap-6 lg:grid-cols-12">
                <div class="rounded-box border border-line bg-surface p-7 lg:col-span-8 lg:p-9">
                    <p class="text-sm font-semibold text-accent">Pekerjaan utama</p>
                    <h3 class="mt-3 text-2xl font-semibold sm:text-[1.75rem]">
                        Desain rumah, perumahan, dan bangunan
                    </h3>
                    <p class="mt-4 max-w-2xl leading-relaxed text-muted">
                        Gambar kerja 2D dan visual 3D eksterior, disesuaikan dengan lahan, kebutuhan, dan anggaran
                        Anda. Setiap ruangan digambar supaya keputusan diambil sebelum pekerjaan dimulai.
                    </p>
                    <ul class="mt-6 list-disc pl-5 text-sm leading-relaxed text-ink sm:columns-2 sm:gap-8">
                        <li class="mb-2">Denah dan tata letak ruangan</li>
                        <li class="mb-2">Tampak depan, samping, dan belakang</li>
                        <li class="mb-2">Potongan dan gambar kerja</li>
                        <li class="mb-2">Visual 3D eksterior dan interior</li>
                    </ul>
                    <a href="#kontak" class="btn btn-secondary mt-8">Diskusikan Denah Anda</a>
                </div>

                <div class="grid gap-6 lg:col-span-4">
                    <div class="rounded-box border border-line bg-surface p-6">
                        <h3 class="text-lg font-semibold">RAB Terperinci</h3>
                        <p class="mt-2 text-sm leading-relaxed text-muted">
                            Rencana anggaran biaya supaya material dan pekerjaan terkontrol sejak awal.
                        </p>
                    </div>
                    <div class="rounded-box border border-line bg-surface p-6">
                        <h3 class="text-lg font-semibold">Interior</h3>
                        <p class="mt-2 text-sm leading-relaxed text-muted">
                            Penataan dan desain ruangan sesuai kebutuhan penghuni dan luas ruang.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-band text-on-navy">
        <div class="mx-auto grid max-w-6xl gap-10 px-5 py-16 lg:grid-cols-12 lg:gap-16 lg:px-8 lg:py-24">
            <div class="lg:col-span-5">
                <h2 class="text-3xl font-semibold sm:text-4xl">PBG dan SLF lewat SIMBG</h2>
                <x-wave-rule class="mt-4 w-24" />
            </div>
            <div class="lg:col-span-7">
                <p class="text-lg leading-relaxed text-on-navy/90">
                    Persetujuan Bangunan Gedung (PBG) dan Sertifikat Laik Fungsi (SLF) diajukan lewat SIMBG. Kami
                    bantu menyiapkan dokumen dan gambar yang diminta, lalu mendampingi prosesnya sampai tuntas.
                </p>
                <a href="#kontak" class="btn btn-invert mt-8">Tanyakan Kebutuhan Izin Anda</a>
            </div>
        </div>
    </section>

    @if ($processSteps->isNotEmpty())
        <section id="proses" class="scroll-mt-20 border-b border-line">
            <div class="mx-auto max-w-6xl px-5 py-16 lg:px-8 lg:py-24">
                <div class="grid gap-10 lg:grid-cols-12 lg:gap-16">
                    <div class="lg:col-span-5">
                        <h2 class="text-3xl font-semibold sm:text-4xl">Cara Kerja</h2>
                        <x-wave-rule class="mt-4 w-24" />
                        <p class="mt-5 max-w-md text-lg text-muted">
                            Alur dari konsultasi pertama sampai bangunan siap dihuni, dikerjakan berurutan dan
                            transparan.
                        </p>
                    </div>
                    <ol class="lg:col-span-7">
                        @foreach ($processSteps as $index => $step)
                            <li class="flex gap-5 border-t border-line py-6 first:border-t-0 first:pt-0">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-navy font-display text-base font-bold text-on-navy">
                                    {{ $index + 1 }}
                                </span>
                                <div class="min-w-0">
                                    <h3 class="text-lg font-semibold">{{ $step->title }}</h3>
                                    @if ($step->description)
                                        <p class="mt-1.5 leading-relaxed text-muted">{{ $step->description }}</p>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </section>
    @endif

    <section id="portofolio" class="scroll-mt-20 border-t border-line">
        <div class="mx-auto max-w-6xl px-5 pt-16 lg:px-8 lg:pt-24">
            <h2 class="text-3xl font-semibold sm:text-4xl">Portofolio</h2>
            <x-wave-rule class="mt-4 w-24" />
            <p class="mt-5 max-w-2xl text-lg text-muted">
                Hasil desain dan pekerjaan yang sudah NA Studio selesaikan.
            </p>
        </div>

        @if ($projects->isEmpty())
            <div class="mt-10 border-y border-line bg-surface">
                <div class="mx-auto max-w-6xl px-5 py-14 lg:px-8 lg:py-16">
                    <p class="max-w-xl text-muted">
                        Foto proyek sedang dikumpulkan. Bagian ini akan menampilkan foto asli desain dan pekerjaan NA
                        Studio, bukan gambar contoh.
                    </p>
                </div>
            </div>
        @else
            @php($featured = $projects->first())
            @php($featuredGallery = $featured->gallery())

            <div class="mx-auto mt-10 max-w-6xl px-5 lg:px-8">
                <article class="rounded-box border border-line bg-surface p-4 sm:p-6">
                    <div class="flex flex-wrap items-end justify-between gap-4">
                        <div>
                            <p class="text-sm font-medium text-muted">Proyek terbaru</p>
                            <h3 class="mt-2 text-2xl font-semibold">
                                <a href="{{ route('projects.show', $featured) }}" class="hover:text-accent">{{ $featured->title }}</a>
                            </h3>
                            <x-project-meta :project="$featured" />
                        </div>
                        @if (count($featuredGallery) > 1)
                            <p class="text-sm text-muted">{{ count($featuredGallery) }} foto</p>
                        @endif
                    </div>

                    <div
                        data-project-slider
                        role="region"
                        aria-roledescription="carousel"
                        aria-label="Galeri proyek {{ $featured->title }}"
                        tabindex="0"
                        class="relative mt-6 overflow-hidden rounded-box border border-line bg-page"
                    >
                        <div data-slide-track class="flex transition-transform duration-200 ease-out motion-reduce:transition-none">
                            @foreach ($featuredGallery as $index => $image)
                                <figure
                                    data-slide
                                    role="group"
                                    aria-roledescription="slide"
                                    aria-label="Foto {{ $index + 1 }} dari {{ count($featuredGallery) }}"
                                    @if ($index > 0) aria-hidden="true" @endif
                                    class="w-full shrink-0"
                                >
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::url($image['path']) }}"
                                        alt="Foto {{ $index + 1 }} proyek {{ $featured->title }}"
                                        width="{{ $image['width'] ?? 1200 }}"
                                        height="{{ $image['height'] ?? 900 }}"
                                        loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                                        class="aspect-[16/9] w-full object-cover"
                                    >
                                </figure>
                            @endforeach
                        </div>

                        @if (count($featuredGallery) > 1)
                            <button type="button" data-slide-prev aria-label="Foto sebelumnya" class="absolute left-3 top-1/2 flex min-h-11 min-w-11 -translate-y-1/2 items-center justify-center rounded-full bg-navy text-lg font-semibold text-on-navy hover:bg-navy-600">&#8249;</button>
                            <button type="button" data-slide-next aria-label="Foto berikutnya" class="absolute right-3 top-1/2 flex min-h-11 min-w-11 -translate-y-1/2 items-center justify-center rounded-full bg-navy text-lg font-semibold text-on-navy hover:bg-navy-600">&#8250;</button>
                            <p data-slide-counter aria-live="polite" class="absolute bottom-3 right-3 rounded-full bg-navy px-3 py-1 text-xs font-semibold text-on-navy">1 / {{ count($featuredGallery) }}</p>
                        @endif
                    </div>

                    <div class="mt-5 flex flex-wrap items-center justify-between gap-4">
                        @if ($featured->description)
                            <p class="max-w-2xl text-sm leading-relaxed text-muted">{{ \Illuminate\Support\Str::limit($featured->description, 160) }}</p>
                        @else
                            <span></span>
                        @endif
                        <a href="{{ route('projects.show', $featured) }}" class="btn btn-secondary">Lihat proyek</a>
                    </div>
                </article>
            </div>

                @if ($projects->count() > 1)
                    <div class="mx-auto max-w-6xl px-5 pb-16 pt-12 lg:px-8 lg:pb-24">
                        <h3 class="text-lg font-semibold">Proyek lainnya</h3>
                        <ul class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($projects->skip(1) as $project)
                                @php($projectGallery = $project->gallery())
                                <li class="overflow-hidden rounded-box border border-line bg-surface transition-colors hover:border-accent">
                                    <a href="{{ route('projects.show', $project) }}" class="group block">
                                        <div class="relative">
                                            <img
                                                src="{{ \Illuminate\Support\Facades\Storage::url($projectGallery[0]['path']) }}"
                                                alt="Proyek {{ $project->title }}"
                                                width="{{ $projectGallery[0]['width'] ?? 1200 }}"
                                                height="{{ $projectGallery[0]['height'] ?? 900 }}"
                                                loading="lazy"
                                                class="aspect-[4/3] w-full object-cover"
                                            >
                                            @if (count($projectGallery) > 1)
                                                <span class="absolute bottom-3 right-3 rounded-full bg-navy px-2.5 py-1 text-xs font-semibold text-on-navy">{{ count($projectGallery) }} foto</span>
                                            @endif
                                        </div>
                                        <div class="px-5 py-4">
                                            <h4 class="text-base font-semibold">{{ $project->title }}</h4>
                                            <x-project-meta :project="$project" compact />
                                            @if ($project->description)
                                                <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-muted">{{ $project->description }}</p>
                                            @endif
                                            <span class="mt-4 inline-flex min-h-11 items-center text-sm font-semibold text-accent group-hover:underline">Lihat proyek</span>
                                        </div>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @else
                    <div class="pb-16 lg:pb-24"></div>
                @endif
            </div>
        @endif
    </section>

    <section id="kontak" class="scroll-mt-20">
        <div class="mx-auto max-w-6xl px-5 py-16 lg:px-8 lg:py-24">
            <h2 class="text-3xl font-semibold sm:text-4xl">Kontak</h2>
            <x-wave-rule class="mt-4 w-24" />
            <p class="mt-5 max-w-2xl text-lg text-muted">
                Sampaikan kebutuhan desain atau izin Anda. Kami balas dengan langkah berikutnya.
            </p>

            <div class="mt-10 grid gap-10 lg:grid-cols-2 lg:gap-16">
                <div>
                    @if ($whatsapp || $email)
                        <ul class="space-y-4">
                            @if ($whatsapp)
                                <li class="rounded-box border border-line bg-surface p-5">
                                    <p class="text-sm font-semibold text-muted">WhatsApp</p>
                                    <a
                                        href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $whatsapp) }}"
                                        class="mt-1 inline-flex min-h-11 items-center text-lg font-semibold text-ink hover:text-accent"
                                        rel="noopener"
                                    >{{ $whatsapp }}</a>
                                </li>
                            @endif
                            @if ($email)
                                <li class="rounded-box border border-line bg-surface p-5">
                                    <p class="text-sm font-semibold text-muted">Email</p>
                                    <a href="mailto:{{ $email }}" class="mt-1 inline-flex min-h-11 items-center text-lg font-semibold text-ink hover:text-accent">{{ $email }}</a>
                                </li>
                            @endif
                        </ul>
                    @else
                        <p class="max-w-md rounded-box border border-line bg-surface p-5 text-sm text-muted">
                            Nomor WhatsApp dan email NA Studio sedang dipastikan dan akan tampil di halaman ini.
                            Sementara itu, kirim pesan lewat formulir di samping.
                        </p>
                    @endif
                </div>

                <div>
                    @if (session('status'))
                        <p role="status" class="mb-5 rounded-box border border-accent/40 bg-surface px-4 py-3 text-sm font-medium text-ink">
                            {{ session('status') }}
                        </p>
                    @endif

                    <form method="POST" action="{{ route('messages.store') }}" class="rounded-box border border-line bg-surface p-6 sm:p-7">
                        @csrf

                        <div>
                            <label class="label" for="name">Nama</label>
                            <input class="input" id="name" name="name" type="text" value="{{ old('name') }}" required maxlength="100" autocomplete="name">
                            @error('name')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mt-4">
                            <label class="label" for="contact">WhatsApp atau email</label>
                            <input class="input" id="contact" name="contact" type="text" value="{{ old('contact') }}" required maxlength="100" placeholder="081234567890 atau nama@contoh.com">
                            @error('contact')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mt-4">
                            <label class="label" for="body">Pesan</label>
                            <textarea class="textarea" id="body" name="body" rows="5" required maxlength="2000" placeholder="Ceritakan kebutuhan desain atau izin Anda...">{{ old('body') }}</textarea>
                            @error('body')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary mt-6 w-full sm:w-auto">Kirim Pesan</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-layout>
