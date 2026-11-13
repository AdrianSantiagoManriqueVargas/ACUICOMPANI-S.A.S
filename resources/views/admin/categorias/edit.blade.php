@extends('layouts.admin')

@section('title', 'Editar categoría | Panel administrativo')

@section('content')
    <div class="mb-6 flex items-center gap-4">
        <a href="{{ route('admin.categorias.index') }}" 
           class="inline-flex items-center gap-2 rounded-md border border-slate-300 bg-white px-3.5 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Volver a categorías
        </a>
        <div>
            <h1 class="text-2xl font-bold text-[#172443]">Editar categoría</h1>
            <p class="text-xs text-slate-500">Modificando: {{ $categoria->nombre }}</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.categorias.update', $categoria) }}" enctype="multipart/form-data">
        @method('PUT')
        @include('admin.categorias._form')
    </form>
@endsection