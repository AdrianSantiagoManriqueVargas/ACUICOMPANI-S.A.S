@extends('layouts.admin')

@section('title', 'Productos | Panel administrativo')

@section('content')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Productos</h1>
        <a href="{{ route('admin.productos.create') }}"
           class="rounded-md bg-[#243c78] px-4 py-2.5 text-sm font-bold text-white transition-colors hover:bg-[#1b2d5c]">
            Nuevo producto
        </a>
    </div>

    {{-- Buscador y filtro por categoría --}}
    <form method="GET" action="{{ route('admin.productos.index') }}" class="mt-4 flex flex-wrap gap-2">
        <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar producto..."
               class="w-full max-w-xs rounded-md border border-slate-300 px-3 py-1.5 text-sm focus:border-[#243c78] focus:outline-none">

        <select name="categoria_id" class="rounded-md border border-slate-300 px-3 py-1.5 text-sm focus:border-[#243c78] focus:outline-none">
            <option value="">Todas las categorías</option>
            @foreach ($categorias as $cat)
                <option value="{{ $cat->id }}" @selected(request('categoria_id') == $cat->id)>
                    {{ $cat->nombre }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="rounded-md bg-[#243c78] px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-[#1b2d5c]">
            Filtrar
        </button>

        @if(request('buscar') || request('categoria_id') || request('filtro'))
            <a href="{{ route('admin.productos.index') }}" class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                Limpiar
            </a>
        @endif
    </form>

    <div class="mt-6 overflow-hidden rounded-lg border border-slate-200 bg-white shadow-[0_8px_28px_rgba(27,48,91,.06)]">
        <div class="hidden items-center gap-4 border-b border-slate-200 bg-[#f6f8fa] px-5 py-3 text-xs font-semibold uppercase tracking-[0.12em] text-slate-500 md:flex">
            <span class="w-12 shrink-0"></span>
            <span class="min-w-0 flex-1">Producto</span>
            <span class="w-40 shrink-0">Categoría</span>
            <span class="w-24 shrink-0 text-center">Medidas</span>
            <span class="w-16 shrink-0 text-center">Orden</span>
            <span class="w-24 shrink-0">Estado</span>
            <span class="w-44 shrink-0 text-right">Acciones</span>
        </div>

        <ul class="divide-y divide-slate-100">
            @forelse ($productos as $producto)
                <li class="flex flex-wrap items-center gap-x-4 gap-y-3 px-5 py-3.5 transition-colors hover:bg-[#f6f8fa]">
                    <div class="h-12 w-12 shrink-0 overflow-hidden rounded-md border border-slate-200 bg-[#f5f7fa]">
                        @if ($producto->imagen)
                            <img src="{{ asset('images/' . $producto->imagen) }}" alt="{{ $producto->nombre }}"
                                class="h-full w-full object-cover">
                        @else
                            <div class="grid h-full w-full place-items-center text-[0.55rem] font-semibold text-slate-400">Sin foto</div>
                        @endif
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-bold text-[#172443]">{{ $producto->nombre }}</p>
                        <p class="mt-0.5 truncate text-xs text-slate-500 md:hidden">
                            {{ $producto->categoria->nombre }} · {{ $producto->medidas_count }} medidas · Orden {{ $producto->orden }}
                        </p>
                    </div>

                    <p class="hidden w-40 shrink-0 truncate text-sm text-slate-600 md:block">{{ $producto->categoria->nombre }}</p>

                    <p class="hidden w-24 shrink-0 text-center text-sm text-slate-600 md:block">{{ $producto->medidas_count }}</p>

                    <p class="hidden w-16 shrink-0 text-center text-sm text-slate-600 md:block">{{ $producto->orden }}</p>

                    <div class="hidden w-24 shrink-0 md:block">
                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold
                            {{ $producto->activo ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-slate-100 text-slate-500 ring-1 ring-slate-200' }}">
                            {{ $producto->activo ? 'Activo' : 'Inactivo' }}
                        </span>
                    </div>

                    <div class="flex w-full shrink-0 items-center justify-end gap-3 md:w-48">
                        <a href="{{ route('admin.productos.edit', $producto) }}"
                        class="inline-flex min-h-10 items-center rounded-md border border-[#243c78] px-4 text-sm font-semibold text-[#243c78] transition-colors hover:bg-[#243c78] hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#243c78]">
                            Editar
                        </a>

                        <form method="POST" action="{{ route('admin.productos.destroy', $producto) }}"
                            onsubmit="return confirm('¿Eliminar este producto? También se eliminarán sus medidas.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="inline-flex min-h-10 items-center rounded-md border border-red-300 px-4 text-sm font-semibold text-red-700 transition-colors hover:bg-red-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
                                Eliminar
                            </button>
                        </form>
                    </div>
                </li>
            @empty
                <li class="px-5 py-10 text-center text-sm text-slate-500">No hay productos todavía.</li>
            @endforelse
        </ul>
    </div>

    <div class="mt-4">
        {{ $productos->links() }}
    </div>
@endsection