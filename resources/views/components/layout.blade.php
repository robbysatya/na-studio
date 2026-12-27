@props(['showProses' => false, 'sectionBase' => '#', 'title' => null, 'description' => null])
@php
    $sectionHref = fn (string $section): string => $sectionBase === '#' ? '#'.$section : $sectionBase.'#'.$section;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'NA Studio: Desain Rumah 2D/3D, RAB, dan Pengurusan PBG-SLF' }}</title>
    <meta name="description" content="{{ $description ?? 'NA Studio mengerjakan desain rumah, perumahan, dan bangunan (2D/3D eksterior dan interior), RAB, serta pengurusan PBG-SLF lewat SIMBG.' }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <script>
        if (localStorage.getItem('theme') === 'dark') document.documentElement.classList.add('dark');
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fonts
</head>
<body class="min-h-screen">
    <a href="#konten" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-box focus:bg-navy focus:px-4 focus:py-2 focus:text-on-navy">
        Lewati ke konten utama
    </a>

    <header data-header class="sticky top-0 z-40 border-b border-line bg-surface transition-shadow duration-150">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-6 px-5 lg:px-8">
            <a href="/" class="flex shrink-0 items-center gap-3">
                <img src="{{ asset('logo-mark.png') }}" alt="" width="440" height="210" class="h-[22px] w-auto dark:hidden">
                <img src="{{ asset('logo-mark-dark.png') }}" alt="" width="440" height="210" class="hidden h-[22px] w-auto dark:block">
                <span class="font-display text-lg font-bold tracking-tight text-ink">NA Studio</span>
            </a>

            <nav aria-label="Navigasi utama" class="hidden md:block">
                <ul class="flex items-center gap-7">
                    <li>
                        <a data-spy href="{{ $sectionHref('layanan') }}" class="nav-link">
                            Layanan
                            <svg class="nav-link-wave" viewBox="0 0 64 8" fill="none" aria-hidden="true" focusable="false">
                                <path d="M2 6c8 0 12-4 20-4s12 4 20 4 12-4 20-4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </a>
                    </li>
                    @if ($showProses)
                        <li>
                            <a data-spy href="{{ $sectionHref('proses') }}" class="nav-link">
                                Proses
                                <svg class="nav-link-wave" viewBox="0 0 64 8" fill="none" aria-hidden="true" focusable="false">
                                    <path d="M2 6c8 0 12-4 20-4s12 4 20 4 12-4 20-4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                </svg>
                            </a>
                        </li>
                    @endif
                    <li>
                        <a data-spy href="{{ $sectionHref('portofolio') }}" class="nav-link">
                            Portofolio
                            <svg class="nav-link-wave" viewBox="0 0 64 8" fill="none" aria-hidden="true" focusable="false">
                                <path d="M2 6c8 0 12-4 20-4s12 4 20 4 12-4 20-4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a data-spy href="{{ $sectionHref('kontak') }}" class="nav-link">
                            Kontak
                            <svg class="nav-link-wave" viewBox="0 0 64 8" fill="none" aria-hidden="true" focusable="false">
                                <path d="M2 6c8 0 12-4 20-4s12 4 20 4 12-4 20-4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </a>
                    </li>
                    <li>
                        <button
                            type="button"
                            data-theme-toggle
                            aria-pressed="false"
                            aria-label="Aktifkan mode gelap"
                            class="inline-flex h-11 w-11 items-center justify-center rounded-box border border-line text-ink transition-colors duration-150 hover:bg-page"
                        >
                            <svg class="h-5 w-5 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" focusable="false">
                                <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <svg class="hidden h-5 w-5 dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" focusable="false">
                                <circle cx="12" cy="12" r="4"/>
                                <path d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4m11.4-11.4 1.4-1.4" stroke-linecap="round"/>
                            </svg>
                        </button>
                    </li>
                    <li>
                        <a href="{{ $sectionHref('kontak') }}" class="btn btn-primary">Konsultasi Gratis</a>
                    </li>
                </ul>
            </nav>

            <div class="flex items-center gap-2 md:hidden">
                <button
                    type="button"
                    data-theme-toggle
                    aria-pressed="false"
                    aria-label="Aktifkan mode gelap"
                    class="inline-flex h-11 w-11 items-center justify-center rounded-box border border-line text-ink"
                >
                    <svg class="h-5 w-5 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" focusable="false">
                        <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <svg class="hidden h-5 w-5 dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" focusable="false">
                        <circle cx="12" cy="12" r="4"/>
                        <path d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4m11.4-11.4 1.4-1.4" stroke-linecap="round"/>
                    </svg>
                </button>
                <button
                    type="button"
                    data-nav-toggle
                    aria-expanded="false"
                    aria-controls="menu-mobile"
                    class="inline-flex h-11 w-11 items-center justify-center rounded-box border border-line text-ink"
                >
                    <span class="sr-only">Buka menu</span>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" focusable="false">
                        <path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round"/>
                    </svg>
                </button>
            </div>
        </div>

        <div id="menu-mobile" data-nav-panel class="hidden border-t border-line bg-surface md:hidden">
            <nav aria-label="Navigasi utama seluler" class="mx-auto max-w-6xl px-5 py-4">
                <ul class="flex flex-col gap-1">
                    <li><a href="{{ $sectionHref('layanan') }}" class="mobile-nav-link">Layanan</a></li>
                    @if ($showProses)
                        <li><a href="{{ $sectionHref('proses') }}" class="mobile-nav-link">Proses</a></li>
                    @endif
                    <li><a href="{{ $sectionHref('portofolio') }}" class="mobile-nav-link">Portofolio</a></li>
                    <li><a href="{{ $sectionHref('kontak') }}" class="mobile-nav-link">Kontak</a></li>
                    <li class="pt-3"><a href="{{ $sectionHref('kontak') }}" class="btn btn-primary w-full">Konsultasi Gratis</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main id="konten">
        {{ $slot }}
    </main>

    <footer class="border-t border-line bg-page">
        <div class="mx-auto flex max-w-6xl flex-col gap-8 px-5 py-10 sm:flex-row sm:items-end sm:justify-between lg:px-8">
            <div>
                <a href="/" class="flex items-center gap-3">
                    <img src="{{ asset('logo-mark.png') }}" alt="" width="440" height="210" class="h-10 w-auto dark:hidden">
                    <img src="{{ asset('logo-mark-dark.png') }}" alt="" width="440" height="210" class="hidden h-10 w-auto dark:block">
                    <span class="font-display text-2xl font-bold tracking-tight text-ink">NA Studio</span>
                </a>
                <p class="mt-4 max-w-xs text-sm text-muted">
                    Desain rumah, perumahan, dan bangunan. Eksterior, interior, RAB, sampai PBG-SLF.
                </p>
            </div>
            <nav aria-label="Navigasi footer" class="sm:text-right">
                <ul class="flex flex-row flex-wrap gap-6 text-sm">
                    <li><a href="{{ $sectionHref('layanan') }}" class="text-ink hover:text-accent">Layanan</a></li>
                    @if ($showProses)
                        <li><a href="{{ $sectionHref('proses') }}" class="text-ink hover:text-accent">Proses</a></li>
                    @endif
                    <li><a href="{{ $sectionHref('portofolio') }}" class="text-ink hover:text-accent">Portofolio</a></li>
                    <li><a href="{{ $sectionHref('kontak') }}" class="text-ink hover:text-accent">Kontak</a></li>
                </ul>
                <p class="mt-6 text-sm text-muted">&copy; {{ date('Y') }} NA Studio</p>
            </nav>
        </div>
    </footer>

</body>
</html>
