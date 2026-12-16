@extends('layouts.app')

@section('title', 'Obrazec je potekel | Spletni herbarij')

@section('content')
    @include('errors._body', [
        'code' => '419',
        'title' => 'Obrazec je potekel.',
        'text' => 'Stran je bila odprta predolgo. Osvežite jo in poskusite znova.',
    ])
@endsection
