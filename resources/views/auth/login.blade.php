<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | Dashboard NA Studio</title>
    <meta name="robots" content="noindex, nofollow">
    <script>
        if (localStorage.getItem('theme') === 'dark') document.documentElement.classList.add('dark');
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fonts
</head>
<body class="flex min-h-screen items-center justify-center px-5 py-12">
    <main class="w-full max-w-md">
        <a href="{{ route('home') }}" class="mx-auto flex w-fit items-center gap-3">
            <img src="{{ asset('logo-mark.png') }}" alt="" width="440" height="210" class="h-8 w-auto dark:hidden">
            <img src="{{ asset('logo-mark-dark.png') }}" alt="" width="440" height="210" class="hidden h-8 w-auto dark:block">
            <span class="font-display text-xl font-bold tracking-tight text-ink">NA Studio</span>
        </a>

        <div class="mt-8 rounded-box border border-line bg-surface p-7 sm:p-8">
            <h1 class="text-center text-2xl font-semibold">Masuk ke Dashboard</h1>
            <p class="mt-2 text-center text-sm text-muted">Halaman khusus admin NA Studio.</p>

            <form method="POST" action="{{ route('login.attempt') }}" class="mt-7">
                @csrf

                <div>
                    <label class="label" for="email">Email</label>
                    <input
                        class="input"
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        required
                        autofocus
                    >
                    @error('email')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-5">
                    <label class="label" for="password">Password</label>
                    <input
                        class="input"
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        required
                    >
                    @error('password')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <label class="mt-5 flex items-center gap-2 text-sm text-muted">
                    <input type="checkbox" name="remember" value="1" class="h-4 w-4 accent-[var(--color-accent)]">
                    Ingat saya di perangkat ini
                </label>

                <button type="submit" class="btn btn-primary mt-7 w-full">Masuk</button>
            </form>
        </div>


        <p class="mt-6 text-center text-sm text-muted">
            <a href="{{ route('home') }}" class="text-ink hover:text-accent">← Kembali ke situs NA Studio</a>
        </p>
    </main>
</body>
</html>
