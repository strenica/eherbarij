@extends('layouts.app')

@section('title', 'Napaka | Spletni herbarij')

@section('content')
    @include('errors._body', [
        'code' => '500',
        'title' => 'Nekaj se je zalomilo.',
        'text' => 'Napaka je zabeležena. Vrnite se v priročnik in poskusite znova.',
    ])
@endsection
