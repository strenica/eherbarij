@extends('layouts.app')

@section('title', $gardenPlant->nickname.' | Moj vrt')

@section('content')
    <div class="mx-auto w-full max-w-[68rem] px-5 py-12 sm:px-8 sm:py-16">
        <p class="text-[13px] text-ink-soft">
            <a href="{{ route('garden.index') }}" class="underline underline-offset-4 hover:text-ink">Moj vrt</a>
            <span aria-hidden="true"> / </span>{{ $gardenPlant->nickname }}
        </p>

        <h1 class="mt-3 font-display text-[2.4rem] leading-tight text-ink">{{ $gardenPlant->nickname }}</h1>
        <p class="mt-1 text-[15px] text-ink-soft">
            @if ($gardenPlant->plant)
                <a href="{{ route('plants.show', $gardenPlant->plant) }}" class="underline underline-offset-4 hover:text-ink">
                    {{ $gardenPlant->plant->name_sl }}
                </a> ·
                <span class="italic">{{ $gardenPlant->plant->name_lat }}</span> ·
            @endif
            {{ $gardenPlant->location }}
            @if ($gardenPlant->acquired_on)
                · od {{ $gardenPlant->acquired_on->format('j. n. Y') }}
            @endif
        </p>

        <div class="mt-10 grid gap-10 lg:grid-cols-[1fr_1fr]">
            <section aria-labelledby="opomniki">
                <h2 id="opomniki" class="font-display text-[1.6rem] text-ink">Opomniki</h2>

                @php $open = $gardenPlant->reminders->whereNull('completed_on')->sortBy('due_on'); @endphp

                @if ($open->isEmpty())
                    <p class="mt-3 text-[15px] text-ink-soft">Trenutno ni odprtih opomnikov.</p>
                @else
                    <ul class="mt-3 divide-y divide-rule border-y border-rule">
                        @foreach ($open as $reminder)
                            <li class="flex flex-wrap items-baseline gap-x-4 gap-y-2 py-3">
                                <span class="text-[15px] text-ink">{{ \App\Support\CareSchedule::label($reminder->action) }}</span>
                                <span class="text-[14px] tnum {{ $reminder->due_on->lt(today()) ? 'text-oxblood' : 'text-ink-soft' }}">
                                    {{ $reminder->due_on->format('j. n. Y') }}
                                    @if ($reminder->due_on->lt(today())) (zamuja) @endif
                                </span>
                                <form method="post" action="{{ route('garden.reminders.complete', [$gardenPlant, $reminder->id]) }}" class="ml-auto">
                                    @csrf
                                    <button type="submit" class="border border-ink px-3 py-1 text-[13px] text-ink transition hover:bg-ink hover:text-paper">
                                        Opravljeno
                                    </button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <h2 class="mt-10 font-display text-[1.6rem] text-ink">Vpiši opravilo</h2>

                <form method="post" action="{{ route('garden.entries.store', $gardenPlant) }}" class="mt-3 grid gap-4">
                    @csrf

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="action" class="block text-[13px] text-ink-soft">Kaj si naredil</label>
                            <select id="action" name="action"
                                    class="mt-1 w-full border-0 border-b border-ink/30 bg-transparent px-0 py-2 text-[15px] text-ink focus:border-gall focus:outline-none focus:ring-0">
                                @foreach ($actions as $action)
                                    <option value="{{ $action }}">{{ \App\Support\CareSchedule::label($action) }}</option>
                                @endforeach
                            </select>
                            @error('action')
                                <p class="mt-1 text-[13px] text-oxblood">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="happened_on" class="block text-[13px] text-ink-soft">Kdaj</label>
                            <input id="happened_on" name="happened_on" type="date" value="{{ \App\Support\Old::text('happened_on', today()->toDateString()) }}" required
                                   class="mt-1 w-full border-0 border-b border-ink/30 bg-transparent px-0 py-2 text-[15px] text-ink focus:border-gall focus:outline-none focus:ring-0">
                            @error('happened_on')
                                <p class="mt-1 text-[13px] text-oxblood">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="note" class="block text-[13px] text-ink-soft">Opomba (neobvezno)</label>
                        <textarea id="note" name="note" rows="2"
                                  class="mt-1 w-full border-0 border-b border-ink/30 bg-transparent px-0 py-2 text-[15px] text-ink focus:border-gall focus:outline-none focus:ring-0">{{ \App\Support\Old::text('note') }}</textarea>
                        @error('note')
                            <p class="mt-1 text-[13px] text-oxblood">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <button type="submit" class="bg-ink px-5 py-2 text-[15px] text-paper transition hover:bg-gall active:translate-y-[1px]">
                            Vpiši v dnevnik
                        </button>
                    </div>
                </form>
            </section>

            <section aria-labelledby="dnevnik">
                <h2 id="dnevnik" class="font-display text-[1.6rem] text-ink">Dnevnik</h2>

                @if ($gardenPlant->diaryEntries->isEmpty())
                    <p class="mt-3 text-[15px] text-ink-soft">Dnevnik je še prazen. Prvi vpis postavi tudi opomnik.</p>
                @else
                    <ul class="mt-3 divide-y divide-rule border-y border-rule">
                        @foreach ($gardenPlant->diaryEntries->sortByDesc('happened_on') as $entry)
                            <li class="py-3">
                                <p class="text-[15px] text-ink">
                                    {{ \App\Support\CareSchedule::label($entry->action) }}
                                    <span class="text-[13px] tnum text-ink-soft">· {{ $entry->happened_on->format('j. n. Y') }}</span>
                                </p>
                                @if ($entry->note)
                                    <p class="mt-1 text-[14px] leading-relaxed text-ink-soft">{{ $entry->note }}</p>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif

                <form method="post" action="{{ route('garden.destroy', $gardenPlant) }}" class="mt-8 border-t border-rule pt-4"
                      onsubmit="return confirm('Odstranim rastlino in njen dnevnik?')">
                    @csrf
                    @method('delete')
                    <button type="submit" class="text-[14px] text-oxblood underline underline-offset-4 hover:text-ink">
                        odstrani rastlino iz vrta
                    </button>
                </form>
            </section>
        </div>
    </div>
@endsection
