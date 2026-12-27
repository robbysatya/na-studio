<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Dashboard' }} | NA Studio</title>
    <meta name="robots" content="noindex, nofollow">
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
<body class="min-h-screen bg-page">
    <div class="flex min-h-screen">
        <aside class="hidden w-60 shrink-0 flex-col border-r border-navy-600 bg-navy text-on-navy lg:flex">
            <a href="{{ route('home') }}" class="flex items-center gap-3 px-5 py-5">
                <img src="{{ asset('logo-mark-dark.png') }}" alt="" width="440" height="210" class="h-6 w-auto">
                <span class="font-display text-base font-bold tracking-tight">NA Studio</span>
            </a>

            <nav aria-label="Navigasi dashboard" class="flex-1 px-3 py-2">
                <ul class="flex flex-col gap-1">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="admin-link text-on-navy hover:bg-white/10" @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" focusable="false"><path d="M4 13h6V4H4v9Zm0 7h6v-5H4v5Zm10 0h6v-9h-6v9Zm0-16v5h6V4h-6Z"/></svg>
                            Ringkasan
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.messages.index') }}" class="admin-link text-on-navy hover:bg-white/10" @if (request()->routeIs('admin.messages.*')) aria-current="page" @endif>
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" focusable="false"><path d="M4 6h16v12H4z"/><path d="m4 7 8 6 8-6"/></svg>
                            Pesan
                            @if (($unreadCount ?? 0) > 0)
                                <span data-unread-badge class="ml-auto inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-on-navy px-1.5 text-xs font-semibold text-navy">{{ $unreadCount > 99 ? '99+' : $unreadCount }}</span>
                            @endif
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.projects.index') }}" class="admin-link text-on-navy hover:bg-white/10" @if (request()->routeIs('admin.projects.*')) aria-current="page" @endif>
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="14" rx="1"/><path d="m3 16 5-5 4 4 3-3 6 6"/></svg>
                            Proyek
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.processSteps.index') }}" class="admin-link text-on-navy hover:bg-white/10" @if (request()->routeIs('admin.processSteps.*')) aria-current="page" @endif>
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" focusable="false"><path d="M8 6h13M8 12h13M8 18h13"/><circle cx="4" cy="6" r="1.5"/><circle cx="4" cy="12" r="1.5"/><circle cx="4" cy="18" r="1.5"/></svg>
                            Proses
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.settings.edit') }}" class="admin-link text-on-navy hover:bg-white/10" @if (request()->routeIs('admin.settings.*')) aria-current="page" @endif>
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .34 1.87l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.7 1.7 0 0 0-1.87-.34 1.7 1.7 0 0 0-1.03 1.56V21a2 2 0 1 1-4 0v-.09A1.7 1.7 0 0 0 8.98 19.4a1.7 1.7 0 0 0-1.87.34l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.7 1.7 0 0 0 .34-1.87 1.7 1.7 0 0 0-1.56-1.03H3a2 2 0 1 1 0-4h.09A1.7 1.7 0 0 0 4.6 8.98a1.7 1.7 0 0 0-.34-1.87l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.7 1.7 0 0 0 1.87.34H9a1.7 1.7 0 0 0 1.03-1.56V3a2 2 0 1 1 4 0v.09c0 .68.4 1.3 1.03 1.56a1.7 1.7 0 0 0 1.87-.34l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.7 1.7 0 0 0-.34 1.87V9c.26.63.88 1.03 1.56 1.03H21a2 2 0 1 1 0 4h-.09a1.7 1.7 0 0 0-1.56 1.03Z"/></svg>
                            Pengaturan
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="border-t border-navy-600 px-3 py-4">
                <div class="flex items-center justify-between gap-2 px-2">
                    <span class="truncate text-sm text-on-navy/80">{{ auth()->user()->name }}</span>
                    <button
                        type="button"
                        data-theme-toggle
                        aria-pressed="false"
                        aria-label="Aktifkan mode gelap"
                        class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-box border border-on-navy/30 text-on-navy"
                    >
                        <svg class="h-5 w-5 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" focusable="false">
                            <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <svg class="hidden h-5 w-5 dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" focusable="false">
                            <circle cx="12" cy="12" r="4"/>
                            <path d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4m11.4-11.4 1.4-1.4" stroke-linecap="round"/>
                        </svg>
                    </button>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="mt-2 px-2">
                    @csrf
                    <button type="submit" class="inline-flex min-h-11 items-center text-sm font-medium text-on-navy/80 underline-offset-4 hover:text-on-navy hover:underline">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header data-header class="sticky top-0 z-30 border-b border-line bg-surface lg:hidden">
                <div class="flex h-16 items-center justify-between gap-3 px-5">
                    <a href="{{ route('home') }}" class="flex items-center gap-2">
                        <img src="{{ asset('logo-mark.png') }}" alt="" width="440" height="210" class="h-5 w-auto dark:hidden">
                        <img src="{{ asset('logo-mark-dark.png') }}" alt="" width="440" height="210" class="hidden h-5 w-auto dark:block">
                        <span class="font-display text-base font-bold tracking-tight text-ink">NA Studio</span>
                    </a>
                    <div class="flex items-center gap-2">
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
                            aria-controls="menu-admin"
                            class="inline-flex h-11 w-11 items-center justify-center rounded-box border border-line text-ink"
                        >
                            <span class="sr-only">Buka menu dashboard</span>
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" focusable="false">
                                <path d="M4 7h16M4 12h16M4 17h16"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div id="menu-admin" data-nav-panel class="hidden border-t border-line bg-surface">
                    <nav aria-label="Navigasi dashboard seluler" class="px-3 py-3">
                        <ul class="flex flex-col gap-1">
                            <li><a href="{{ route('admin.dashboard') }}" class="mobile-nav-link">Ringkasan</a></li>
                            <li><a href="{{ route('admin.messages.index') }}" class="mobile-nav-link">Pesan @if (($unreadCount ?? 0) > 0) ({{ $unreadCount }}) @endif</a></li>
                            <li><a href="{{ route('admin.projects.index') }}" class="mobile-nav-link">Proyek</a></li>
                            <li><a href="{{ route('admin.processSteps.index') }}" class="mobile-nav-link">Proses</a></li>
                            <li><a href="{{ route('admin.settings.edit') }}" class="mobile-nav-link">Pengaturan</a></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="mobile-nav-link w-full text-left">Keluar</button>
                                </form>
                            </li>
                        </ul>
                    </nav>
                </div>
            </header>

            <main class="flex-1 px-5 py-8 lg:px-10 lg:py-10">
                @if (session('status'))
                    <p role="status" class="mb-6 rounded-box border border-accent/40 bg-surface px-4 py-3 text-sm font-medium text-ink">
                        {{ session('status') }}
                    </p>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>

    <dialog data-confirm-dialog aria-labelledby="confirm-delete-title" aria-describedby="confirm-delete-message" class="m-auto w-[min(28rem,calc(100vw-2rem))] max-w-none rounded-box border border-line bg-surface p-0 text-ink shadow-overlay">
        <div class="p-6">
            <h2 id="confirm-delete-title" data-confirm-title class="font-display text-xl font-semibold"></h2>
            <p id="confirm-delete-message" data-confirm-message class="mt-2 text-sm text-muted"></p>
            <div class="mt-6 flex flex-wrap justify-end gap-3">
                <button type="button" data-confirm-cancel class="btn btn-secondary">Batal</button>
                <button type="button" data-confirm-accept class="btn btn-danger">Hapus</button>
            </div>
        </div>
    </dialog>
</body>
</html>
