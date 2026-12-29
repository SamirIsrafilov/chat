@extends('layouts.app')

@section('title', 'Chat')

@section('content')
    <h3>Xoş gəldiniz, {{ auth()->user()->name }}!</h3>
    <p class="text-muted">Otaqlar Mərhələ 4-də əlavə olunacaq.</p>
@endsection