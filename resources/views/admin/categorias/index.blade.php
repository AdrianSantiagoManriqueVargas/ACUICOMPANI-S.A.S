@extends('layouts.admin')

@section('title', 'Categorias | Panel administrativo')

@section('content')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Categorías</h1>
        <a href="{{ route('admin.categorias.create') }}"
           class="rounded-md bg-[#243c78] px-4 py-2.5 text-sm font-bold text-white transition-colors hover:bg-[#1b2d5c]">
            Nueva categoría
        </a>
    </div>

    {{-- Buscador --}}
    <form method="GET" action="{{ route('admin.categorias.index') }}" class="mt-4 flex gap-2">
        <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar categoría..."
               class="w-full max-w-xs rounded-md border border-slate-300 px-3 py-1.5 text-sm focus:border-[#243c78] focus:outline-none">
        <button type="submit" class="rounded-md bg-[#243c78] px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-[#1b2d5c]">
            Buscar
        </button>
        @if(request('buscar'))
            <a href="{{ route('admin.categorias.index') }}" class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                Limpiar
            </a>
        @endif
    </form>

    <div class="mt-6 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
        @forelse ($categorias as $categoria)
            <article class="flex flex-col overflow-hidden rounded-lg border border-slate-200 bg-white shadow-[0_8px_28px_rgba(27,48,91,.06)]">
                <div class="relative h-44 bg-[#f5f7fa]">
                    @if ($categoria->imagen)
                        <img src="{{ asset('images/' . $categoria->imagen) }}" alt="{{ $categoria->nombre }}"
                            class="h-full w-full object-cover">
                    @else
                        <div class="grid h-full place-items-center">
                            <span class="text-sm font-semibold text-slate-400">Sin foto</span>
                        </div>
                    @endif

                    <span class="absolute left-3 top-3 rounded-md bg-[#172443]/85 px-2.5 py-1 text-xs font-bold text-white">
                        Orden {{ $categoria->orden }}
                    </span>

                    <span class="absolute right-3 top-3 rounded-full px-3 py-1 text-xs font-semibold
                        {{ $categoria->activo ? 'bg-emerald-600 text-white' : 'bg-slate-600 text-white' }}">
                        {{ $categoria->activo ? 'Activa' : 'Inactiva' }}
                    </span>
                </div>

                <div class="flex flex-1 flex-col p-6">
                    <h2 class="text-lg font-bold text-[#172443]">{{ $categoria->nombre }}</h2>

                    @if ($categoria->descripcion)
                        <p class="mt-2 line-clamp-2 text-sm leading-6 text-slate-600">{{ $categoria->descripcion }}</p>
                    @endif

                    <p class="mt-3 text-sm font-semibold text-[#243c78]">
                        {{ $categoria->productos_count }} {{ $categoria->productos_count === 1 ? 'producto' : 'productos' }}
                    </p>

                    <div class="mt-auto flex flex-wrap items-center gap-3 pt-6">
                        <a href="{{ route('admin.categorias.edit', $categoria) }}"
                        class="inline-flex min-h-10 items-center rounded-md border border-[#243c78] px-4 text-sm font-semibold text-[#243c78] transition-colors hover:bg-[#243c78] hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#243c78]">
                            Editar
                        </a>

                        <form method="POST" action="{{ route('admin.categorias.destroy', $categoria) }}"
                            onsubmit="return confirm('¿Eliminar esta categoría? También se eliminarán sus productos y medidas.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="inline-flex min-h-10 items-center rounded-md border border-red-300 px-4 text-sm font-semibold text-red-700 transition-colors hover:bg-red-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
                                Eliminar
                            </button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <p class="col-span-full rounded-lg border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500">
                No hay categorías todavía.
            </p>
        @endforelse
    </div>

{{-- PAGINACION
    <div class="mt-4">
        {{ $categorias->links() }}
    </div> 
--}}

@endsection 