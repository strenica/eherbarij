@extends('layouts.app')

@section('title', $plant->name_sl.' – '.$plant->name_lat.' | Spletni herbarij')
@section('description', Str::limit($plant->care, 150))

@section('content')
    <article class="mx-auto w-full max-w-[68rem] px-5 py-10 sm:px-8 sm:py-14">
        <p class="text-[13px] text-ink-soft">
            <a href="{{ route('home') }}" class="underline underline-offset-4 hover:text-ink">Priročnik</a>
            <span aria-hidden="true"> / </span>
            <span>{{ $plant->category?->name ?? $plant->type }}</span>
        </p>

        <header class="mt-8 grid gap-10 lg:grid-cols-[1.15fr_1fr] lg:items-start lg:gap-14">
            <div>
                <h1 class="font-display text-[2.8rem] leading-[1.02] tracking-[-0.02em] text-ink sm:text-[3.8rem]">
                    {{ $plant->name_sl }}
                </h1>
                <p class="mt-2 font-display text-[1.15rem] italic text-ink-soft">{{ $plant->name_lat }}</p>
                <p class="mt-4 max-w-[30rem] text-[15px] leading-relaxed text-ink-soft">{{ $plant->family }}</p>

                <dl class="mt-9 grid grid-cols-2 gap-x-8 border-t border-rule text-[15px] sm:grid-cols-3">
                    @foreach ([
                        ['Svetloba', $plant->light->label()],
                        ['Zalivanje', $plant->water->label()],
                        ['Težavnost', $plant->difficulty->label()],
                        ['Temperatura', $plant->temp_min.'–'.$plant->temp_max.' °C'],
                        ['Vlaga', $plant->humidity],
                        ['Velikost', $plant->size],
                    ] as [$label, $value])
                        <div class="border-b border-rule py-3">
                            <dt class="text-[13px] text-ink-soft">{{ $label }}</dt>
                            <dd class="mt-0.5 tnum">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>

                <p class="mt-5 text-[15px] leading-relaxed text-ink-soft">
                    <span class="text-ink">Zemlja:</span> {{ $plant->soil }}.
                </p>

                <p @class(['mt-6 text-[15px] leading-relaxed', 'text-oxblood' => $plant->pets_toxic, 'text-ink-soft' => ! $plant->pets_toxic])>
                    @if ($plant->pets_toxic)
                        Strupena za hišne ljubljenčke. <span class="text-ink-soft">{{ ucfirst($plant->pets) }}.</span>
                    @else
                        Ni strupena za hišne ljubljenčke. <span>{{ ucfirst($plant->pets) }}.</span>
                    @endif
                </p>
            </div>

            <figure>
                <div class="border border-rule">
                    @if ($plant->cover_image)
                        @php
                            $srcset = $plant->coverSrcset();
                        @endphp
                        <picture class="block">
                            @if ($srcset)
                                <source type="image/webp" srcset="{{ $srcset }}"
                                        sizes="(min-width: 1024px) 520px, 100vw">
                            @endif
                            <img src="{{ asset($plant->cover_image) }}"
                                 alt="{{ $plant->name_sl }}, {{ $plant->name_lat }}"
                                 class="block h-full w-full object-cover">
                        </picture>
                    @else
                        <div class="flex aspect-[4/3] items-center justify-center bg-paper-deep">
                            <span class="font-display text-[3rem] text-ink/20">{{ Str::substr($plant->name_sl, 0, 1) }}</span>
                        </div>
                    @endif
                </div>
                @if ($plant->cover_image)
                    <figcaption class="mt-2 text-[12px] leading-relaxed text-ink-soft">
                        {{ $plant->image_author ?: 'neznan avtor' }} · {{ $plant->image_license }}
                        @if ($plant->image_source_url)
                            · <a href="{{ $plant->image_source_url }}" rel="nofollow noopener" target="_blank"
                                 class="underline underline-offset-2 hover:text-ink">izvirnik</a>
                        @endif
                    </figcaption>
                @endif

                <dl class="mt-3 border-t border-rule pt-2 text-[12px] leading-relaxed text-ink-soft">
                    <div class="flex items-baseline justify-between gap-3">
                        <dt>Zbirka</dt>
                        <dd class="tnum">Herb. {{ str_pad((string) $plant->id, 3, '0', STR_PAD_LEFT) }}</dd>
                    </div>
                    @if ($plant->published_at)
                        <div class="flex items-baseline justify-between gap-3">
                            <dt>V priročniku od</dt>
                            <dd class="tnum">{{ $plant->published_at->format('j. n. Y') }}</dd>
                        </div>
                    @endif
                </dl>
            </figure>
        </header>

        <div class="mt-14 grid gap-10 border-t border-rule pt-10 lg:grid-cols-[1.15fr_1fr] lg:gap-14">
            <section aria-labelledby="nega">
                <h2 id="nega" class="font-display text-[1.75rem] leading-tight text-ink">Kako jo negovati</h2>
                <p class="mt-3 text-[17px] leading-[1.7] text-ink">{{ $plant->care }}</p>

                <p class="mt-4 text-[15px] leading-relaxed text-ink-soft">
                    {{ $plant->light->hint() }} {{ $plant->water->hint() }}
                </p>

                <h2 class="mt-10 font-display text-[1.4rem] leading-tight text-ink">Pogoste bolezni</h2>
                <p class="mt-2 text-[15px] leading-relaxed text-ink">{{ ucfirst($plant->diseases) }}.</p>

                <h2 class="mt-8 font-display text-[1.4rem] leading-tight text-ink">Kaj pomenijo spremembe</h2>
                <p class="mt-2 text-[15px] leading-relaxed text-ink">{{ $plant->problems }}</p>
            </section>

            <section aria-labelledby="koledar">
                <h2 id="koledar" class="font-display text-[1.75rem] leading-tight text-ink">Koledar</h2>

                @php
                    $rows = ['setev' => $plant->sowing, 'cvetenje' => $plant->flowering, 'obiranje' => $plant->harvest];
                    $letters = ['J', 'F', 'M', 'A', 'M', 'J', 'J', 'A', 'S', 'O', 'N', 'D'];
                @endphp

                <table class="mt-4 w-full border-collapse text-[13px]">
                    <caption class="sr-only">Meseci setve, cvetenja in obiranja</caption>
                    <thead>
                        <tr class="border-b border-ink text-ink-soft">
                            <th scope="col" class="w-[86px] pb-1.5 text-left font-normal">mesec</th>
                            @foreach ($letters as $letter)
                                <th scope="col" class="pb-1.5 text-center font-normal">{{ $letter }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $label => $months)
                            <tr class="border-b border-rule">
                                <th scope="row" class="py-2 text-left font-normal text-ink-soft">{{ $label }}</th>
                                @foreach ($letters as $index => $letter)
                                    @php $on = \App\Support\Calendar::hasMonth($months, $index + 1); @endphp
                                    <td class="px-0.5 py-2">
                                        <span @class([
                                            'block h-4',
                                            'bg-ink' => $on,
                                            'bg-paper-deep' => ! $on,
                                        ])></span>
                                        <span class="sr-only">{{ $on ? 'da' : 'ne' }}</span>
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <p class="mt-3 text-[13px] leading-relaxed text-ink-soft">
                    Setev {{ \App\Support\Calendar::label($plant->sowing, 'ni odvisna od meseca') }},
                    cvetenje {{ \App\Support\Calendar::label($plant->flowering, 'ni zabeleženo') }},
                    obiranje {{ \App\Support\Calendar::label($plant->harvest, 'ni zabeleženo') }}.
                </p>

                <h2 class="mt-10 font-display text-[1.4rem] leading-tight text-ink">Viri</h2>
                <ul class="mt-2 space-y-1 text-[14px] text-ink-soft">
                    @forelse ($plant->sources as $source)
                        <li>
                            @if ($source->url)
                                <a href="{{ $source->url }}" rel="nofollow noopener" target="_blank"
                                   class="underline underline-offset-2 hover:text-ink">{{ $source->label }}</a>
                            @else
                                {{ $source->label }}
                            @endif
                        </li>
                    @empty
                        <li>Viri še niso vneseni.</li>
                    @endforelse
                </ul>
            </section>
        </div>

        <p class="mt-12 border-t border-rule pt-6">
            <a href="{{ route('home') }}" class="text-[15px] text-ink-soft underline underline-offset-4 hover:text-ink">
                Nazaj na priročnik
            </a>
        </p>
    </article>
@endsection
