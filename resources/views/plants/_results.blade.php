@php
    $plural = fn (int $n) => match (true) {
        $n === 1 => 'rastlina',
        $n === 2 => 'rastlini',
        $n === 3 || $n === 4 => 'rastline',
        default => 'rastlin',
    };

    $count = $plants->count();
    $handbookTotal = \App\Models\Plant::count();
@endphp

<div id="rezultati">
    <div class="flex flex-wrap items-baseline justify-between gap-2 border-b border-ink pb-2 text-[13px] text-ink-soft">
        <p role="status" class="tnum">{{ $count }} {{ $plural($count) }}</p>
        <p>po abecedi</p>
    </div>

    @if ($plants->isEmpty())
        <div class="border-b border-rule py-14">
            <p class="font-display text-[1.6rem] leading-tight text-ink">Ni rastline, ki bi ustrezala vsem omejitvam.</p>
            <p class="mt-2 max-w-[32rem] text-[15px] text-ink-soft">
                V priročniku je {{ $handbookTotal }} {{ $plural($handbookTotal) }}. Odstranite eno od omejitev ali poskusite s krajšim iskalnim nizom.
            </p>
            <a href="{{ route('home') }}"
               class="mt-6 inline-block border-b border-ink pb-0.5 text-[15px] text-ink transition hover:text-gall hover:border-gall">
                Pokaži vse rastline
            </a>
        </div>
    @else
        <ul class="divide-y divide-rule border-b border-rule">
            @foreach ($plants as $plant)
                <li>
                    <a href="{{ route('plants.show', $plant) }}"
                       class="group flex items-start gap-5 py-5 sm:items-center sm:gap-7">
                        <span class="w-[84px] shrink-0 sm:w-[148px]">
                            <span class="block aspect-[4/3] overflow-hidden bg-paper-deep">
                                @if ($plant->cover_image)
                                    @php
                                        $srcset = $plant->coverSrcset();
                                    @endphp
                                    <picture class="block h-full w-full">
                                        @if ($srcset)
                                            <source type="image/webp" srcset="{{ $srcset }}"
                                                    sizes="(min-width: 640px) 148px, 84px">
                                        @endif
                                        <img src="{{ asset($plant->cover_image) }}"
                                             alt="{{ $plant->name_sl }}, {{ $plant->name_lat }}"
                                             loading="lazy"
                                             class="h-full w-full object-cover">
                                    </picture>
                                @else
                                    <span class="flex h-full w-full items-center justify-center font-display text-[2rem] text-ink/20">
                                        {{ Str::substr($plant->name_sl, 0, 1) }}
                                    </span>
                                @endif
                            </span>
                        </span>

                        <span class="min-w-0 flex-1">
                            <span class="block font-display text-[1.4rem] leading-tight tracking-[-0.01em] text-ink underline-offset-4 group-hover:underline sm:text-[1.6rem]">
                                {{ $plant->name_sl }}
                            </span>
                            <span class="mt-0.5 block font-display text-[15px] italic text-ink-soft">
                                {{ $plant->name_lat }}
                            </span>
                            <span class="mt-2 block text-[13px] leading-relaxed text-ink-soft">
                                {{ $plant->family }} · {{ $plant->type }} ·
                                {{ match ($plant->light) {
                                    \App\Enums\Light::Senca => 'senca',
                                    \App\Enums\Light::Polsenca => 'polsenca',
                                    \App\Enums\Light::Sonce => 'sonce',
                                } }} ·
                                {{ match ($plant->water) {
                                    \App\Enums\Water::Malo => 'malo vode',
                                    \App\Enums\Water::Srednje => 'zmerno zalivanje',
                                    \App\Enums\Water::Veliko => 'veliko vode',
                                } }} ·
                                {{ match ($plant->difficulty) {
                                    \App\Enums\Difficulty::Lahka => 'lahka nega',
                                    \App\Enums\Difficulty::Srednja => 'srednja nega',
                                    \App\Enums\Difficulty::Zahtevna => 'zahtevna nega',
                                } }}
                            </span>
                        </span>

                        @if ($plant->pets_toxic)
                            <span class="w-[68px] shrink-0 text-right text-[11px] leading-snug text-oxblood sm:w-[92px] sm:text-[12px]">
                                strupena za živali
                            </span>
                        @endif
                    </a>
                </li>
            @endforeach
        </ul>

        <p class="mt-4 max-w-[38rem] text-[13px] leading-relaxed text-ink-soft">
            Zalivanje in nega se z letnim časom spreminjata. Navedbe veljajo za obdobje rasti, od pomladi do jeseni.
        </p>
    @endif
</div>
