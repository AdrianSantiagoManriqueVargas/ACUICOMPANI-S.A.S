@extends('layouts.admin')

@section('title', 'Nueva categoria | Panel administrativo')

@section('content')
    <h1 class="text-2xl font-bold">Nueva categoría</h1>

    <form method="POST" action="{{ route('admin.categorias.store') }}" enctype="multipart/form-data" class="mt-6 max-w-xl">
        @include('admin.categorias._form')
    </form>
@endsection