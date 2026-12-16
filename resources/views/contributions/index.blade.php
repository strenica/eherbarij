@extends('layouts.app')

@section('title', 'Moji prispevki | Spletni herbarij')

@section('content')
    <div class="mx-auto w-full max-w-[68rem] px-5 py-12 sm:px-8 sm:py-16">
        <h1 class="font-display text-[2.4rem] leading-tight text-ink">Moji prispevki</h1>
        <p class="mt-2 max-w-[38rem] text-[15px] leading-relaxed text-ink-soft">
            Prispevek gre skozi štiri stanja: osnutek, v pregledu, objavljeno ali zavrnjeno z obrazložitvijo.
        </p>

        @if ($contributions->isEmpty())
            <p class="mt-8 border-t border-rule pt-6 text-[15px] text-ink-soft">
                Ni še nobenega prispevka. Prvega lahko napišeš spodaj.
            </p>
        @else
            <ul class="mt-8 divide-y divide-rule border-y border-rule">
                @foreach ($contributions as $contribution)
                    <li class="py-4">
                        <div class="flex flex-wrap items-baseline gap-x-4 gap-y-1">
                            <span class="font-display text-[1.3rem] leading-tight text-ink">{{ $contribution->title }}</span>
                            <span @class([
                                'text-[13px]',
                                'text-oxblood' => $contribution->status === \App\Enums\ContributionStatus::Zavrnjeno,
                                'text-ink' => $contribution->status === \App\Enums\ContributionStatus::Objavljeno,
                                'text-ink-soft' => ! in_array($contribution->status, [\App\Enums\ContributionStatus::Zavrnjeno, \App\Enums\ContributionStatus::Objavljeno], true),
                            ])>{{ $contribution->status->label() }}</span>
                            @if ($contribution->plant)
                                <span class="text-[13px] text-ink-soft">· {{ $contribution->plant->name_sl }}</span>
                            @endif
                            <span class="ml-auto text-[13px] tnum text-ink-soft">{{ $contribution->created_at->format('j. n. Y') }}</span>
                        </div>

                        <p class="mt-2 max-w-[46rem] text-[14px] leading-relaxed text-ink-soft">
                            {{ \Illuminate\Support\Str::limit($contribution->body, 220) }}
                        </p>

                        @if ($contribution->rejection_reason)
                            <p class="mt-2 max-w-[46rem] border-l-2 border-oxblood pl-3 text-[14px] text-ink">
                                <span class="text-oxblood">Obrazložitev:</span> {{ $contribution->rejection_reason }}
                            </p>
                        @endif

                        <div class="mt-3 flex flex-wrap items-center gap-4">
                            @if ($contribution->status === \App\Enums\ContributionStatus::Osnutek)
                                <form method="post" action="{{ route('contributions.submit', $contribution) }}">
                                    @csrf
                                    <button type="submit" class="border border-ink px-3 py-1 text-[13px] text-ink transition hover:bg-ink hover:text-paper">
                                        Pošlji v pregled
                                    </button>
                                </form>
                            @endif

                            @if ($contribution->status !== \App\Enums\ContributionStatus::Vpregledu)
                                <form method="post" action="{{ route('contributions.destroy', $contribution) }}"
                                      onsubmit="return confirm('Izbrišem prispevek?')">
                                    @csrf
                                    @method('delete')
                                    <button type="submit" class="text-[13px] text-oxblood underline underline-offset-4 hover:text-ink">
                                        izbriši
                                    </button>
                                </form>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif

        <h2 class="mt-12 font-display text-[1.6rem] text-ink">Nov prispevek</h2>

        <form method="post" action="{{ route('contributions.store') }}" class="mt-4 grid max-w-[42rem] gap-4">
            @csrf

            <div>
                <label for="title" class="block text-[13px] text-ink-soft">Naslov</label>
                <input id="title" name="title" type="text" value="{{ \App\Support\Old::text('title') }}" required
                       class="mt-1 w-full border-0 border-b border-ink/30 bg-transparent px-0 py-2 text-[17px] text-ink focus:border-gall focus:outline-none focus:ring-0">
                @error('title')
                    <p class="mt-1 text-[13px] text-oxblood">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="plant_id" class="block text-[13px] text-ink-soft">O kateri rastlini (neobvezno)</label>
                <select id="plant_id" name="plant_id"
                        class="mt-1 w-full border-0 border-b border-ink/30 bg-transparent px-0 py-2 text-[15px] text-ink focus:border-gall focus:outline-none focus:ring-0">
                    <option value="">— splošno —</option>
                    @foreach ($handbook as $plant)
                        <option value="{{ $plant->id }}" @selected(old('plant_id') == $plant->id)>{{ $plant->name_sl }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="body" class="block text-[13px] text-ink-soft">Besedilo (vsaj 20 znakov)</label>
                <textarea id="body" name="body" rows="6" required
                          class="mt-1 w-full border-0 border-b border-ink/30 bg-transparent px-0 py-2 text-[15px] leading-relaxed text-ink focus:border-gall focus:outline-none focus:ring-0">{{ \App\Support\Old::text('body') }}</textarea>
                @error('body')
                    <p class="mt-1 text-[13px] text-oxblood">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <button type="submit" class="bg-ink px-6 py-2.5 text-[15px] text-paper transition hover:bg-gall active:translate-y-[1px]">
                    Shrani osnutek
                </button>
            </div>
        </form>
    </div>
@endsection
