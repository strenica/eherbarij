@extends('layouts.app')

@section('title', 'Moj vrt | Spletni herbarij')

@section('content')
    <div class="mx-auto w-full max-w-[68rem] px-5 py-12 sm:px-8 sm:py-16">
        <h1 class="font-display text-[2.4rem] leading-tight text-ink">Moj vrt</h1>
        <p class="mt-2 max-w-[36rem] text-[15px] leading-relaxed text-ink-soft">
            Rastline, ki jih neguješ, in opomniki, ki jih sistem izračuna iz pravil nege.
        </p>

        @if ($gardenPlants->isEmpty())
            <p class="mt-8 border-t border-rule pt-6 text-[15px] text-ink-soft">
                Vrt je še prazen. Dodaj prvo rastlino spodaj ali jo izberi v
                <a href="{{ route('home') }}" class="underline underline-offset-4 hover:text-ink">priročniku</a>.
            </p>
        @else
            <ul class="mt-8 divide-y divide-rule border-y border-rule">
                @foreach ($gardenPlants as $gardenPlant)
                    @php $next = $gardenPlant->reminders->whereNull('completed_on')->sortBy('due_on')->first(); @endphp
                    <li>
                        <a href="{{ route('garden.show', $gardenPlant) }}" class="flex flex-wrap items-baseline gap-x-6 gap-y-1 py-4">
                            <span class="font-display text-[1.4rem] leading-tight text-ink underline-offset-4 hover:underline">
                                {{ $gardenPlant->nickname }}
                            </span>
                            <span class="text-[14px] italic text-ink-soft">{{ $gardenPlant->plant?->name_lat }}</span>
                            <span class="text-[13px] text-ink-soft">{{ $gardenPlant->location }}</span>
                            <span class="ml-auto text-[13px] tnum {{ $next && $next->due_on->lt(today()) ? 'text-oxblood' : 'text-ink-soft' }}">
                                @if ($next)
                                    {{ $next->due_on->lt(today()) ? 'zamuja' : 'opomnik' }}:
                                    {{ \App\Support\CareSchedule::label($next->action) }}, {{ $next->due_on->format('j. n. Y') }}
                                @else
                                    brez opomnika
                                @endif
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif

        <h2 class="mt-12 font-display text-[1.6rem] text-ink">Dodaj rastlino</h2>

        <form method="post" action="{{ route('garden.store') }}" class="mt-4 grid max-w-[38rem] gap-4">
            @csrf

            <div>
                <label for="plant_id" class="block text-[13px] text-ink-soft">Rastlina iz priročnika (neobvezno)</label>
                <select id="plant_id" name="plant_id"
                        class="mt-1 w-full border-0 border-b border-ink/30 bg-transparent px-0 py-2 text-[15px] text-ink focus:border-gall focus:outline-none focus:ring-0">
                    <option value="">— svoja rastlina —</option>
                    @foreach ($handbook as $plant)
                        <option value="{{ $plant->id }}" @selected(old('plant_id') == $plant->id)>{{ $plant->name_sl }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="nickname" class="block text-[13px] text-ink-soft">Ime, po katerem jo kličeš</label>
                <input id="nickname" name="nickname" type="text" value="{{ \App\Support\Old::text('nickname') }}" required
                       class="mt-1 w-full border-0 border-b border-ink/30 bg-transparent px-0 py-2 text-[17px] text-ink focus:border-gall focus:outline-none focus:ring-0">
                @error('nickname')
                    <p class="mt-1 text-[13px] text-oxblood">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="location" class="block text-[13px] text-ink-soft">Kje stoji</label>
                    <select id="location" name="location"
                            class="mt-1 w-full border-0 border-b border-ink/30 bg-transparent px-0 py-2 text-[15px] text-ink focus:border-gall focus:outline-none focus:ring-0">
                        <option value="notranjost">notranjost</option>
                        <option value="balkon">balkon</option>
                        <option value="vrt">vrt</option>
                    </select>
                    @error('location')
                        <p class="mt-1 text-[13px] text-oxblood">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="acquired_on" class="block text-[13px] text-ink-soft">Od kdaj jo imaš</label>
                    <input id="acquired_on" name="acquired_on" type="date" value="{{ \App\Support\Old::text('acquired_on') }}"
                           class="mt-1 w-full border-0 border-b border-ink/30 bg-transparent px-0 py-2 text-[15px] text-ink focus:border-gall focus:outline-none focus:ring-0">
                    @error('acquired_on')
                        <p class="mt-1 text-[13px] text-oxblood">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <button type="submit" class="bg-ink px-6 py-2.5 text-[15px] text-paper transition hover:bg-gall active:translate-y-[1px]">
                    Dodaj v vrt
                </button>
            </div>
        </form>
    </div>
@endsection
