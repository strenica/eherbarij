@extends('layouts.app')

@section('title', 'Preveč poskusov | Spletni herbarij')

@section('content')
    @include('errors._body', [
        'code' => '429',
        'title' => 'Preveč poskusov.',
        'text' => 'Poskusite znova čez minuto.',
    ])
@endsection
