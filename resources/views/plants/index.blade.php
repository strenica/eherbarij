@extends('layouts.app')

@section('title', 'Spletni herbarij – priročnik o rastlinah')

@section('content')
    <div class="mx-auto w-full max-w-[68rem] px-5 pt-14 sm:px-8 sm:pt-20">
        <h1 class="max-w-[38rem] font-display text-[2.5rem] leading-[1.06] tracking-[-0.015em] text-ink sm:text-[3.4rem]">
            Rastline za slovensko okno in vrt
        </h1>

        <p class="mt-5 max-w-[34rem] text-[17px] leading-[1.65] text-ink-soft">
            Priročnik zbira, kaj posamezna rastlina potrebuje: koliko svetlobe, kdaj jo zaliti,
            v katero zemljo jo posaditi in kaj pomenijo rumeni listi. Išče se po slovenskem in
            latinskem imenu, šumnikov ni treba pisati.
        </p>

        <form id="filter" method="get" action="{{ route('home') }}" class="mt-10"
              hx-get="{{ route('home') }}"
              hx-target="#rezultati"
              hx-swap="outerHTML"
              hx-push-url="true"
              hx-trigger="submit, change, keyup changed delay:350ms from:input[name=q]">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end">
                <div class="flex-1">
                    <div class="flex items-baseline justify-between gap-3">
                        <label for="q" class="block text-[13px] text-ink-soft">Iskanje po imenu</label>
                        <p class="hidden text-[13px] text-ink-soft sm:block" aria-hidden="true">
                            s tipko <kbd class="kbd">/</kbd> skočiš v polje
                        </p>
                    </div>
                    <input id="q" name="q" type="search" value="{{ $filters['q'] ?? '' }}"
                           placeholder="monstera, bazilika, Ocimum"
                           class="mt-1 w-full border-0 border-b border-ink/30 bg-transparent px-0 py-2 text-[17px] text-ink placeholder:text-ink-soft/60 focus:border-gall focus:outline-none focus:ring-0">
                </div>

                <button type="submit"
                        class="bg-ink px-6 py-2.5 text-[15px] text-paper transition hover:bg-gall active:translate-y-[1px]">
                    Pokaži rastline
                </button>
            </div>

            <fieldset class="mt-8 grid gap-x-6 gap-y-4 sm:grid-cols-2 lg:grid-cols-4">
                <legend class="sr-only">Omejitve pri iskanju</legend>

                @php
                    $selects = [
                        'light' => ['label' => 'Svetloba', 'options' => \App\Enums\Light::cases()],
                        'water' => ['label' => 'Zalivanje', 'options' => \App\Enums\Water::cases()],
                        'difficulty' => ['label' => 'Težavnost', 'options' => \App\Enums\Difficulty::cases()],
                    ];
                @endphp

                @foreach ($selects as $name => $select)
                    <div>
                        <label for="{{ $name }}" class="block text-[13px] text-ink-soft">{{ $select['label'] }}</label>
                        <select id="{{ $name }}" name="{{ $name }}"
                                class="mt-1 w-full border-0 border-b border-ink/30 bg-transparent px-0 py-2 text-[15px] text-ink focus:border-gall focus:outline-none focus:ring-0">
                            <option value="">vse</option>
                            @foreach ($select['options'] as $option)
                                <option value="{{ $option->value }}" @selected(($filters[$name] ?? null) === $option->value)>
                                    {{ $option->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endforeach

                <div>
                    <label for="type" class="block text-[13px] text-ink-soft">Vrsta</label>
                    <select id="type" name="type"
                            class="mt-1 w-full border-0 border-b border-ink/30 bg-transparent px-0 py-2 text-[15px] text-ink focus:border-gall focus:outline-none focus:ring-0">
                        <option value="">vse</option>
                        @foreach ($types as $type)
                            <option value="{{ $type }}" @selected(($filters['type'] ?? null) === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>
            </fieldset>

            <div class="mt-6 flex flex-wrap items-center justify-between gap-4">
                <label class="inline-flex cursor-pointer items-center gap-2 text-[15px] text-ink">
                    <input type="checkbox" name="indoor" value="1" @checked($filters['indoor'] ?? false)
                           class="size-4 accent-gall">
                    samo za notranjost
                </label>
                <a href="{{ route('home') }}" class="text-[14px] text-ink-soft underline underline-offset-4 hover:text-ink">
                    počisti izbiro
                </a>
            </div>
        </form>
    </div>

    <div class="mx-auto w-full max-w-[68rem] px-5 pb-10 pt-12 sm:px-8">
        @include('plants._results', ['plants' => $plants, 'filters' => $filters])
    </div>
@endsection
