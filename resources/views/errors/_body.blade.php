<div class="mx-auto w-full max-w-[68rem] px-5 py-20 sm:px-8">
    <p class="text-[13px] text-ink-soft">Napaka {{ $code }}</p>

    <h1 class="mt-4 max-w-[26rem] font-display text-[2.4rem] leading-[1.05] tracking-[-0.015em] text-ink sm:text-[3rem]">
        {{ $title }}
    </h1>

    <p class="mt-5 max-w-[30rem] text-[17px] leading-[1.65] text-ink-soft">{{ $text }}</p>

    <a href="{{ route('home') }}"
       class="mt-8 inline-block border-b border-ink pb-0.5 text-[15px] text-ink transition hover:border-gall hover:text-gall">
        Nazaj v priročnik
    </a>
</div>
