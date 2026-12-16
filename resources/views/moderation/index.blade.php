@extends('layouts.app')

@section('title', 'Moderacija | Spletni herbarij')

@section('content')
    <div class="mx-auto w-full max-w-[68rem] px-5 py-12 sm:px-8 sm:py-16">
        <h1 class="font-display text-[2.4rem] leading-tight text-ink">Moderacija</h1>
        <p class="mt-2 max-w-[38rem] text-[15px] leading-relaxed text-ink-soft">
            Prispevki, ki čakajo na pregled. Zavrnitev mora imeti obrazložitev, ker jo avtor vidi v svojem seznamu.
        </p>

        <h2 class="mt-10 font-display text-[1.6rem] text-ink">V pregledu ({{ $pending->count() }})</h2>

        @if ($pending->isEmpty())
            <p class="mt-3 border-t border-rule pt-4 text-[15px] text-ink-soft">Ni prispevkov, ki bi čakali.</p>
        @else
            <ul class="mt-3 space-y-6">
                @foreach ($pending as $contribution)
                    <li class="border-t border-rule pt-4">
                        <p class="font-display text-[1.3rem] leading-tight text-ink">{{ $contribution->title }}</p>
                        <p class="mt-1 text-[13px] text-ink-soft">
                            {{ $contribution->author->name }} · {{ $contribution->created_at->format('j. n. Y') }}
                            @if ($contribution->plant) · {{ $contribution->plant->name_sl }} @endif
                        </p>

                        <p class="mt-3 max-w-[48rem] whitespace-pre-line text-[15px] leading-relaxed text-ink">{{ $contribution->body }}</p>

                        <div class="mt-4 flex flex-wrap items-start gap-6">
                            <form method="post" action="{{ route('moderation.approve', $contribution) }}">
                                @csrf
                                <button type="submit" class="bg-ink px-4 py-2 text-[14px] text-paper transition hover:bg-gall active:translate-y-[1px]">
                                    Objavi
                                </button>
                            </form>

                            <form method="post" action="{{ route('moderation.reject', $contribution) }}" class="flex flex-1 flex-wrap items-end gap-3">
                                @csrf
                                <div class="min-w-[16rem] flex-1">
                                    <label for="reason-{{ $contribution->id }}" class="block text-[13px] text-ink-soft">Obrazložitev zavrnitve</label>
                                    <input id="reason-{{ $contribution->id }}" name="reason" type="text" required
                                           class="mt-1 w-full border-0 border-b border-ink/30 bg-transparent px-0 py-2 text-[15px] text-ink focus:border-gall focus:outline-none focus:ring-0"
                                           value="{{ \App\Support\Old::text('reason') }}">
                                    @error('reason')
                                        <p class="mt-1 text-[13px] text-oxblood">{{ $message }}</p>
                                    @enderror
                                </div>
                                <button type="submit" class="border border-oxblood px-4 py-2 text-[14px] text-oxblood transition hover:bg-oxblood hover:text-paper">
                                    Zavrni
                                </button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif

        <h2 class="mt-12 font-display text-[1.6rem] text-ink">Zadnji pregledi</h2>

        @if ($reviewed->isEmpty())
            <p class="mt-3 border-t border-rule pt-4 text-[15px] text-ink-soft">Še ni pregledanih prispevkov.</p>
        @else
            <ul class="mt-3 divide-y divide-rule border-y border-rule">
                @foreach ($reviewed as $contribution)
                    <li class="flex flex-wrap items-baseline gap-x-4 gap-y-1 py-3">
                        <span class="text-[15px] text-ink">{{ $contribution->title }}</span>
                        <span class="text-[13px] text-ink-soft">{{ $contribution->author->name }}</span>
                        <span @class([
                            'text-[13px]',
                            'text-oxblood' => $contribution->status === \App\Enums\ContributionStatus::Zavrnjeno,
                            'text-ink' => $contribution->status === \App\Enums\ContributionStatus::Objavljeno,
                        ])>{{ $contribution->status->label() }}</span>
                        <span class="ml-auto text-[13px] tnum text-ink-soft">
                            {{ $contribution->reviewed_at?->format('j. n. Y') }}
                        </span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection
