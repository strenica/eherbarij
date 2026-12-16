@extends('layouts.app')

@section('title', 'Ni dovoljeno | Spletni herbarij')

@section('content')
    @include('errors._body', [
        'code' => '403',
        'title' => 'Za to stran nimate pravice.',
        'text' => 'Prijavite se z računom, ki ima to pravico, ali se vrnite v priročnik.',
    ])
@endsection
