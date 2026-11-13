@extends('layouts.admin')

@section('title', 'Nuevo producto | Panel administrativo')

@section('content')
    <h1 class="text-2xl font-bold">Nuevo producto</h1>

    <form method="POST" action="{{ route('admin.productos.store') }}" enctype="multipart/form-data" class="mt-6 max-w-xl">
        @include('admin.productos._form')
    </form>
@endsection