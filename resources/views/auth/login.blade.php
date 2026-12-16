@extends('layouts.app')

@section('title', 'Prijava | Spletni herbarij')

@section('content')
    <div class="mx-auto w-full max-w-[68rem] px-5 py-14 sm:px-8 sm:py-20">
        <div class="max-w-[26rem]">
            <h1 class="font-display text-[2.2rem] leading-tight text-ink">Prijava</h1>
            <p class="mt-2 text-[15px] text-ink-soft">
                Prijavljeni uporabnik vodi svoj vrt, piše dnevnik in oddaja prispevke.
            </p>

            <form method="post" action="{{ route('login.store') }}" class="mt-8">
                @csrf

                <div>
                    <label for="email" class="block text-[13px] text-ink-soft">E-pošta</label>
                    <input id="email" name="email" type="email" value="{{ \App\Support\Old::text('email') }}" required autofocus
                           autocomplete="username"
                           @error('email') aria-invalid="true" aria-describedby="napaka-email" @enderror
                           class="mt-1 w-full border-0 border-b border-ink/30 bg-transparent px-0 py-2 text-[17px] text-ink focus:border-gall focus:outline-none focus:ring-0">
                    @error('email')
                        <p id="napaka-email" class="mt-1 text-[13px] text-oxblood">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-5">
                    <label for="password" class="block text-[13px] text-ink-soft">Geslo</label>
                    <input id="password" name="password" type="password" required
                           autocomplete="current-password"
                           @error('password') aria-invalid="true" aria-describedby="napaka-geslo" @enderror
                           class="mt-1 w-full border-0 border-b border-ink/30 bg-transparent px-0 py-2 text-[17px] text-ink focus:border-gall focus:outline-none focus:ring-0">
                    @error('password')
                        <p id="napaka-geslo" class="mt-1 text-[13px] text-oxblood">{{ $message }}</p>
                    @enderror
                </div>

                <label class="mt-5 inline-flex items-center gap-2 text-[14px] text-ink">
                    <input type="checkbox" name="remember" value="1" class="size-4 accent-gall">
                    zapomni si me
                </label>

                <div class="mt-8 flex flex-wrap items-center gap-5">
                    <button type="submit" class="bg-ink px-6 py-2.5 text-[15px] text-paper transition hover:bg-gall active:translate-y-[1px]">
                        Prijavi se
                    </button>
                    <a href="{{ route('register') }}" class="text-[15px] text-ink-soft underline underline-offset-4 hover:text-ink">
                        še nimam računa
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
