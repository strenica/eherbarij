<!DOCTYPE html>
<html lang="sl" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Spletni herbarij – priročnik o rastlinah in osebni vrt')</title>
    <meta name="description" content="@yield('description', 'Spletni herbarij poveže skupnostni priročnik o rastlinah z osebnim vrtom: svetloba, zalivanje, nega in opomniki v slovenščini.')">
    <meta name="theme-color" content="#f3f2ec">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('favicon-32.png') }}" sizes="32x32" type="image/png">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    @vite(['resources/css/app.css'])
    <script src="{{ asset('js/htmx.min.js') }}" defer></script>
</head>
<body class="flex min-h-full flex-col">
    <a href="#vsebina" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:bg-ink focus:px-4 focus:py-2 focus:text-paper">
        Preskoči na vsebino
    </a>

    <header class="border-b border-rule">
        <div class="mx-auto flex w-full max-w-[68rem] items-baseline justify-between gap-4 px-5 py-6 sm:px-8">
            <a href="{{ route('home') }}" class="font-display text-[1.65rem] leading-none tracking-[-0.01em] text-ink">
                Herbarij
            </a>

            <nav aria-label="Glavna navigacija" class="text-[15px]">
                <ul class="flex items-baseline gap-6">
                    <li>
                        <a href="{{ route('home') }}"
                           @if (request()->routeIs('home', 'plants.*')) aria-current="page" @endif
                           class="text-ink-soft underline-offset-[5px] transition hover:text-ink hover:underline">
                            Priročnik
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('home') }}#filter"
                           class="text-ink-soft underline-offset-[5px] transition hover:text-ink hover:underline">
                            Iskanje
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <main id="vsebina" class="flex-1">
        @yield('content')
    </main>

    <footer class="mt-20 border-t border-rule">
        <div class="mx-auto w-full max-w-[68rem] px-5 py-8 text-[13px] leading-relaxed text-ink-soft sm:px-8">
            <p>Spletni herbarij je seminarska naloga pri predmetu TPO na Fakulteti za računalništvo in informatiko, študijsko leto 2026/2027.</p>
            <p class="mt-1">Podatki so povzeti iz virov, navedenih pri vsaki rastlini. Fotografije so s spletišča Wikimedia Commons, avtor in licenca sta zapisana pod sliko.</p>
        </div>
    </footer>
    <script>
        document.addEventListener('keydown', (event) => {
            if (event.key !== '/' || event.metaKey || event.ctrlKey) return;

            const field = document.getElementById('q');
            const tag = document.activeElement?.tagName ?? '';

            if (!field || /^(INPUT|TEXTAREA|SELECT)$/.test(tag)) return;

            event.preventDefault();
            field.focus();
        });
    </script>
</body>
</html>
