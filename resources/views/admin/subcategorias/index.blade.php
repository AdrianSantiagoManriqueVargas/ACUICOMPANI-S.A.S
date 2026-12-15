
@extends('layouts.admin')

@section('title', 'Subcategorías | Panel administrativo')

@section('content')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Subcategorías</h1>

        <a href="{{ route('admin.subcategorias.create') }}"
           class="rounded-md bg-[#243c78] px-4 py-2.5 text-sm font-bold text-white transition-colors hover:bg-[#1b2d5c]">
            Nueva subcategoría
        </a>
    </div>

    <div class="mt-6 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
        @forelse ($subcategorias as $subcategoria)
            <article class="flex flex-col rounded-lg border border-slate-200 bg-white p-6 shadow-[0_8px_28px_rgba(27,48,91,.06)]">

                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-[#172443]">
                            {{ $subcategoria->nombre }}
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            {{ $subcategoria->categoria->nombre }}
                        </p>
                    </div>

                    <span class="rounded-full px-3 py-1 text-xs font-semibold
                        {{ $subcategoria->activo ? 'bg-emerald-600 text-white' : 'bg-slate-600 text-white' }}">
                        {{ $subcategoria->activo ? 'Activa' : 'Inactiva' }}
                    </span>
                </div>

                <p class="mt-4 text-sm font-semibold text-[#243c78]">
                    {{ $subcategoria->productos_count }}
                    {{ $subcategoria->productos_count === 1 ? 'producto' : 'productos' }}
                </p>

                <p class="mt-2 text-xs text-slate-500">
                    Orden: {{ $subcategoria->orden }}
                </p>

                <div class="mt-auto flex flex-wrap items-center gap-3 pt-6">
                    <a href="{{ route('admin.subcategorias.edit', $subcategoria) }}"
                       class="inline-flex min-h-10 items-center rounded-md border border-[#243c78] px-4 text-sm font-semibold text-[#243c78] transition-colors hover:bg-[#243c78] hover:text-white">
                        Editar
                    </a>

                    <form method="POST"
                          action="{{ route('admin.subcategorias.destroy', $subcategoria) }}"
                          onsubmit="return confirm('¿Eliminar esta subcategoría? Sus productos quedarán asociados directamente a su categoría principal.');">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="inline-flex min-h-10 items-center rounded-md border border-red-300 px-4 text-sm font-semibold text-red-700 transition-colors hover:bg-red-50">
                            Eliminar
                        </button>
                    </form>
                </div>
            </article>
        @empty
            <p class="col-span-full rounded-lg border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500">
                No hay subcategorías todavía.
            </p>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $subcategorias->links() }}
    </div>
@endsection
