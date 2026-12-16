@extends('layouts.app')

@section('title', 'Te strani ni | Spletni herbarij')

@section('content')
    @include('errors._body', [
        'code' => '404',
        'title' => 'Te strani ni.',
        'text' => 'Naslov je morda napačen ali pa je bila rastlina umaknjena iz priročnika.',
    ])
@endsection
