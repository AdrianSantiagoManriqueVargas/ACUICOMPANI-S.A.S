@extends('layouts.admin')

@section('title', 'Panel administrativo | Acuicompani S.A.S')

@section('content')
    <h1 class="text-2xl font-bold">Bienvenido, {{ auth()->user()->name }}</h1>
    <p class="mt-2 text-sm text-slate-600">Desde aquí vas a poder administrar las categorías y productos del catálogo.</p>
@endsection