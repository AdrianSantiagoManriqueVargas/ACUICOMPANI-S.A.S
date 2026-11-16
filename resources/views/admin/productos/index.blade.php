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

        @if(request('buscar') || request('categoria_id'))
            <a href="{{ route('admin.productos.index') }}" class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                Limpiar
            </a>
        @endif
    </form>

    <div class="mt-6 overflow-x-auto rounded-md border border-slate-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#243c78] text-white">
                <tr>
                    <th class="px-4 py-2.5 font-semibold">Nombre</th>
                    <th class="px-4 py-2.5 font-semibold">Categoría</th>
                    <th class="px-4 py-2.5 font-semibold">Medidas</th>
                    <th class="px-4 py-2.5 font-semibold">Estado</th>
                    <th class="px-4 py-2.5"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($productos as $producto)
                    <tr class="odd:bg-[#f6f8fa]">
                        <td class="px-4 py-2.5">
                            <div class="flex items-center gap-3">
                                @if ($producto->imagen)
                                    <img src="{{ asset('images/' . $producto->imagen) }}" alt=""
                                        class="h-10 w-10 shrink-0 rounded-md border border-slate-200 object-cover">
                                @else
                                    <div class="grid h-10 w-10 shrink-0 place-items-center rounded-md border border-dashed border-slate-300 bg-[#f5f7fa]">
                                        <span class="text-[0.6rem] font-semibold text-slate-400">Sin foto</span>
                                    </div>
                                @endif
                                <span class="font-semibold text-[#172443]">{{ $producto->nombre }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-2.5 text-slate-600">{{ $producto->categoria->nombre }}</td>
                        <td class="px-4 py-2.5 text-slate-600">{{ $producto->medidas_count }}</td>
                        <td class="px-4 py-2.5">
                            @if ($producto->activo)
                                <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">Activo</span>
                            @else
                                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-500">Inactivo</span>
                            @endif
                        </td>

                        {{-- Acciones --}}
                        <td class="px-4 py-2.5">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.productos.edit', $producto) }}"
                                class="rounded-md border border-[#243c78] px-3 py-1.5 text-xs font-semibold text-[#243c78] transition-colors hover:bg-[#243c78] hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#243c78]">
                                    Editar
                                </a>

                                <form method="POST" action="{{ route('admin.productos.destroy', $producto) }}"
                                    onsubmit="return confirm('¿Eliminar este producto? También se eliminarán sus medidas.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="rounded-md border border-red-300 px-3 py-1.5 text-xs font-semibold text-red-700 transition-colors hover:bg-red-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
                                        Eliminar
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-slate-500">No hay productos todavía.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $productos->links() }}
    </div>
@endsection