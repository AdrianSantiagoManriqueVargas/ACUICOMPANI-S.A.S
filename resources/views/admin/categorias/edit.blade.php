@extends('layouts.admin')

@section('title', 'Editar categoria | Panel administrativo')

@section('content')
    <h1 class="text-2xl font-bold">Editar categoría</h1>

    <form method="POST" action="{{ route('admin.categorias.update', $categoria) }}" enctype="multipart/form-data" class="mt-6 max-w-xl">
        @method('PUT')
        @include('admin.categorias._form')
    </form>
@endsection