@extends('layouts.app')

@section('title', 'Uporabniki | Skrbnik')

@section('content')
    <div class="mx-auto w-full max-w-[68rem] px-5 py-12 sm:px-8 sm:py-16">
        <h1 class="font-display text-[2.4rem] leading-tight text-ink">Uporabniki</h1>
        <p class="mt-2 max-w-[38rem] text-[15px] leading-relaxed text-ink-soft">
            Vloge določajo, kaj kdo vidi: uporabnik vodi vrt in piše prispevke, moderator jih pregleduje, skrbnik upravlja uporabnike.
        </p>

        <div class="mt-8 overflow-x-auto">
            <table class="w-full border-collapse text-[15px]">
                <caption class="sr-only">Seznam uporabnikov in njihovih vlog</caption>
                <thead>
                    <tr class="border-b border-ink text-[13px] text-ink-soft">
                        <th scope="col" class="py-2 text-left font-normal">Ime</th>
                        <th scope="col" class="py-2 text-left font-normal">E-pošta</th>
                        <th scope="col" class="py-2 text-left font-normal">Vloga</th>
                        <th scope="col" class="py-2 text-left font-normal"><span class="sr-only">Spremeni</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr class="border-b border-rule">
                            <td class="py-3">{{ $user->name }}</td>
                            <td class="py-3 text-ink-soft">{{ $user->email }}</td>
                            <td class="py-3">{{ $user->role->label() }}</td>
                            <td class="py-3">
                                @if ($user->id !== auth()->id())
                                    <form method="post" action="{{ route('admin.users.update', $user) }}" class="flex items-center gap-2">
                                        @csrf
                                        @method('patch')
                                        <label for="role-{{ $user->id }}" class="sr-only">Vloga za {{ $user->name }}</label>
                                        <select id="role-{{ $user->id }}" name="role"
                                                class="border-0 border-b border-ink/30 bg-transparent px-0 py-1 text-[14px] text-ink focus:border-gall focus:outline-none focus:ring-0">
                                            @foreach ($roles as $role)
                                                <option value="{{ $role->value }}" @selected($user->role === $role)>{{ $role->label() }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="border border-ink px-2 py-1 text-[13px] text-ink transition hover:bg-ink hover:text-paper">
                                            shrani
                                        </button>
                                    </form>
                                @else
                                    <span class="text-[13px] text-ink-soft">to si ti</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
