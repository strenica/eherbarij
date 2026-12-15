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
    {{ Vite::fonts() }}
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
                <ul class="flex flex-wrap items-baseline gap-x-5 gap-y-2 text-[15px]">
                    <li>
                        <a href="{{ route('home') }}"
                           @if (request()->routeIs('home', 'plants.*')) aria-current="page" @endif
                           class="text-ink-soft underline-offset-[5px] transition hover:text-ink hover:underline">
                            Priročnik
                        </a>
                    </li>

                    @auth
                        <li>
                            <a href="{{ route('garden.index') }}"
                               @if (request()->routeIs('garden.*')) aria-current="page" @endif
                               class="text-ink-soft underline-offset-[5px] transition hover:text-ink hover:underline">
                                Moj vrt
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('contributions.index') }}"
                               @if (request()->routeIs('contributions.*')) aria-current="page" @endif
                               class="text-ink-soft underline-offset-[5px] transition hover:text-ink hover:underline">
                                Prispevki
                            </a>
                        </li>

                        @if (auth()->user()->isModerator())
                            <li>
                                <a href="{{ route('moderation.index') }}"
                                   @if (request()->routeIs('moderation.*')) aria-current="page" @endif
                                   class="text-ink-soft underline-offset-[5px] transition hover:text-ink hover:underline">
                                    Moderacija
                                </a>
                            </li>
                        @endif

                        @if (auth()->user()->isAdmin())
                            <li>
                                <a href="{{ route('admin.users.index') }}"
                                   @if (request()->routeIs('admin.*')) aria-current="page" @endif
                                   class="text-ink-soft underline-offset-[5px] transition hover:text-ink hover:underline">
                                    Skrbnik
                                </a>
                            </li>
                        @endif

                        <li>
                            <form method="post" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="text-ink-soft underline-offset-[5px] transition hover:text-ink hover:underline">
                                    Odjava ({{ auth()->user()->name }})
                                </button>
                            </form>
                        </li>
                    @else
                        <li>
                            <a href="{{ route('login') }}"
                               class="text-ink-soft underline-offset-[5px] transition hover:text-ink hover:underline">
                                Prijava
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('register') }}"
                               class="text-ink-soft underline-offset-[5px] transition hover:text-ink hover:underline">
                                Registracija
                            </a>
                        </li>
                    @endauth
                </ul>
            </nav>
        </div>
    </header>

    <main id="vsebina" class="flex-1">
        @if (session('status'))
            <div class="mx-auto w-full max-w-[68rem] px-5 pt-6 sm:px-8">
                <p class="border-l-2 border-ink pl-3 text-[15px] text-ink" role="status">{{ session('status') }}</p>
            </div>
        @endif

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
