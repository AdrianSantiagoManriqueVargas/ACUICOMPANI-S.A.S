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

    <div class="mt-6 overflow-x-auto rounded-md border border-slate-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#243c78] text-white">
                <tr>
                    <th class="px-4 py-2.5 font-semibold">Nombre</th>
                    <th class="px-4 py-2.5 font-semibold">Productos</th>
                    <th class="px-4 py-2.5 font-semibold">Estado</th>
                    <th class="px-4 py-2.5"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($categorias as $categoria)
                    <tr class="odd:bg-[#f6f8fa]">
                        <td class="px-4 py-2.5">
                            <div class="flex items-center gap-3">
                                @if ($categoria->imagen)
                                    <img src="{{ asset('images/' . $categoria->imagen) }}" alt=""
                                        class="h-10 w-10 shrink-0 rounded-md border border-slate-200 object-cover">
                                @else
                                    <div class="grid h-10 w-10 shrink-0 place-items-center rounded-md border border-dashed border-slate-300 bg-[#f5f7fa]">
                                        <span class="text-[0.6rem] font-semibold text-slate-400">Sin foto</span>
                                    </div>
                                @endif
                                <span class="font-semibold text-[#172443]">{{ $categoria->nombre }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-2.5 text-slate-600">{{ $categoria->productos()->count() }}</td>
                        <td class="px-4 py-2.5">
                            @if ($categoria->activo)
                                <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">Activa</span>
                            @else
                                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-500">Inactiva</span>
                            @endif
                        </td>

                        {{-- Acciones --}}
                        <td class="px-4 py-2.5">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.categorias.edit', $categoria) }}"
                                class="rounded-md border border-[#243c78] px-3 py-1.5 text-xs font-semibold text-[#243c78] transition-colors hover:bg-[#243c78] hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#243c78]">
                                    Editar
                                </a>

                                <form method="POST" action="{{ route('admin.categorias.destroy', $categoria) }}"
                                    onsubmit="return confirm('¿Eliminar esta categoría? También se eliminarán sus productos y medidas.');">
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
                        <td colspan="4" class="px-4 py-6 text-center text-slate-500">No hay categorías todavía.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $categorias->links() }}
    </div>
@endsection 