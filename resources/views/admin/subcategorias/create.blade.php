@extends('layouts.admin')

@section('title', 'Nueva subcategoría | Panel administrativo')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-[#172443]">Nueva subcategoría</h1>
        <p class="mt-1 text-sm text-slate-500">
            Registra una subcategoría dentro de una categoría principal.
        </p>
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-md border border-red-200 bg-red-50 p-4">
            <p class="text-sm font-bold text-red-700">
                Revisa los siguientes errores:
            </p>
            <ul class="mt-2 list-inside list-disc text-sm text-red-600">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.subcategorias.store') }}">
        @include('admin.subcategorias._form')
    </form>
@endsection
