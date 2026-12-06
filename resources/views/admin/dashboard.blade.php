@extends('layouts.admin')

@section('title', 'Panel administrativo | Acuicompani S.A.S')

@section('content')
    {{-- Saludo y bienvenida --}}
    <div>
        <h1 class="text-xl font-bold text-[#172443] sm:text-2xl">Bienvenido, {{ auth()->user()->name }}</h1>
        <p class="mt-0.5 text-xs text-slate-500 sm:text-sm">Panel de control y catálogo de Acuicompani S.A.S.</p>
    </div>

    {{-- 1. Tarjetas de métricas principales --}}
    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <a href="{{ route('admin.categorias.index') }}"
           class="group rounded-lg border border-slate-200 bg-white p-4 shadow-sm transition-all hover:border-[#243c78] hover:shadow-md sm:p-5">
            <div class="flex items-center justify-between text-slate-500">
                <span class="text-xs font-bold uppercase tracking-wider">Categorías</span>
                <span class="text-xs text-[#243c78] group-hover:underline">Ver listado →</span>
            </div>
            <p class="mt-2 text-2xl font-extrabold text-[#20366f] sm:text-3xl">{{ $resumen['categorias'] }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ $resumen['categorias_activas'] }} visibles en el catálogo</p>
        </a>

        <a href="{{ route('admin.productos.index') }}"
           class="group rounded-lg border border-slate-200 bg-white p-4 shadow-sm transition-all hover:border-[#243c78] hover:shadow-md sm:p-5">
            <div class="flex items-center justify-between text-slate-500">
                <span class="text-xs font-bold uppercase tracking-wider">Productos</span>
                <span class="text-xs text-[#243c78] group-hover:underline">Ver listado →</span>
            </div>
            <p class="mt-2 text-2xl font-extrabold text-[#20366f] sm:text-3xl">{{ $resumen['productos'] }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ $resumen['productos_activos'] }} visibles en el catálogo</p>
        </a>

        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Medidas técnicas</span>
            <p class="mt-2 text-2xl font-extrabold text-[#20366f] sm:text-3xl">{{ $resumen['medidas'] }}</p>
            <p class="mt-1 text-xs text-slate-500">Diámetros y capacidades registrados</p>
        </div>
    </div>

    {{-- 2. Distribución: 1 columna en móvil, 2 columnas en pantallas grandes --}}
    <div class="mt-6 grid grid-cols-1 gap-6 lg:mt-8 lg:grid-cols-[1.4fr_1fr] lg:gap-8">

        {{-- BLOQUE: Últimos productos modificados --}}
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h2 class="text-sm font-bold text-[#172443] sm:text-base">Últimos productos editados</h2>
                    <p class="text-xs text-slate-500">Actividad reciente en el inventario</p>
                </div>
                <a href="{{ route('admin.productos.index') }}" 
                   class="text-xs font-semibold text-[#243c78] hover:underline">
                    Ver todos →
                </a>
            </div>

            <div class="mt-3 divide-y divide-slate-100">
                @forelse ($ultimosProductos as $prod)
                    <div class="flex items-center justify-between py-3 gap-2.5">
                        <div class="flex items-center gap-3 min-w-0">
                            @if ($prod->imagen)
                                <img src="{{ asset('images/' . $prod->imagen) }}" alt="" 
                                     class="h-10 w-10 shrink-0 rounded-md border border-slate-200 object-cover sm:h-12 sm:w-12">
                            @else
                                <div class="grid h-10 w-10 shrink-0 place-items-center rounded-md bg-slate-100 text-slate-400 sm:h-12 sm:w-12">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            @endif

                            <div class="min-w-0 flex-1">
                                <p class="truncate text-xs font-bold text-[#172443] sm:text-sm">{{ $prod->nombre }}</p>
                                <p class="text-[0.7rem] text-slate-500 sm:text-xs truncate">
                                    {{ $prod->categoria->nombre ?? 'Sin categoría' }} · {{ $prod->updated_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>

                        {{-- Botón editar --}}
                        <a href="{{ route('admin.productos.edit', $prod) }}"
                           class="inline-flex shrink-0 items-center rounded-md border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-bold text-[#243c78] shadow-sm hover:bg-slate-50">
                            Editar
                        </a>
                    </div>
                @empty
                    <p class="py-6 text-center text-xs text-slate-500">Aún no hay productos registrados.</p>
                @endforelse
            </div>
        </div>

        {{-- BLOQUE LATERAL: Pendientes, Radiografía y Accesos Rápidos --}}
        <div class="space-y-6">

            {{-- Pendientes del catálogo --}}
            <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500">Pendientes del catálogo</h2>

                @if ($alertas['productos_sin_imagen'] === 0 && $alertas['productos_sin_medidas'] === 0)
                    <div class="mt-3 flex items-center gap-2.5 rounded-md border border-emerald-200 bg-emerald-50 p-3 text-xs font-medium text-emerald-800">
                        <svg class="h-4 w-4 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>¡Todo al día! Todos los productos tienen foto y medidas técnicas.</span>
                    </div>
                @else
                    <div class="mt-3 space-y-2.5">
                        @if ($alertas['productos_sin_imagen'] > 0)
                            <div class="flex items-center justify-between gap-2.5 rounded-md border border-amber-200 bg-amber-50/80 p-3">
                                <div class="text-xs text-amber-900">
                                    <p class="font-bold">{{ $alertas['productos_sin_imagen'] }} producto(s) sin foto</p>
                                    <p class="text-[0.68rem] text-amber-700">Se ven vacíos en la web</p>
                                </div>
                                <a href="{{ route('admin.productos.index', ['filtro' => 'sin_imagen']) }}" 
                                   class="rounded-md border border-amber-300 bg-white px-3 py-1.5 text-xs font-bold text-amber-900 shadow-sm hover:bg-amber-100">
                                    Revisar
                                </a>
                            </div>
                        @endif

                        @if ($alertas['productos_sin_medidas'] > 0)
                            <div class="flex items-center justify-between gap-2.5 rounded-md border border-amber-200 bg-amber-50/80 p-3">
                                <div class="text-xs text-amber-900">
                                    <p class="font-bold">{{ $alertas['productos_sin_medidas'] }} sin medidas</p>
                                    <p class="text-[0.68rem] text-amber-700">No tienen tabla técnica</p>
                                </div>
                                <a href="{{ route('admin.productos.index', ['filtro' => 'sin_medidas']) }}" 
                                   class="rounded-md border border-amber-300 bg-white px-3 py-1.5 text-xs font-bold text-amber-900 shadow-sm hover:bg-amber-100">
                                    Revisar
                                </a>
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            {{-- Radiografía rápida: Productos por categoría --}}
            <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-2.5 mb-2.5">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500">Productos por categoría</h2>
                    <a href="{{ route('admin.categorias.index') }}" class="text-xs font-semibold text-[#243c78] hover:underline">
                        Administrar →
                    </a>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse ($categoriasConteo as $cat)
                        <a href="{{ route('admin.productos.index', ['categoria_id' => $cat->id]) }}"
                           class="flex items-center justify-between py-2 px-1.5 rounded-md transition-colors hover:bg-slate-50 group">
                            <span class="text-xs font-medium text-slate-700 group-hover:text-[#243c78] truncate">
                                {{ $cat->nombre }}
                            </span>
                            <span class="shrink-0 rounded-full bg-slate-100 px-2 py-0.5 text-xs font-bold text-slate-600 group-hover:bg-[#243c78] group-hover:text-white transition-colors">
                                {{ $cat->productos_count }}
                            </span>
                        </a>
                    @empty
                        <p class="py-2 text-xs text-slate-500">No hay categorías registradas.</p>
                    @endforelse
                </div>
            </div>

            {{-- Accesos rápidos táctiles --}}
            <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">Accesos rápidos</h2>
                <div class="space-y-2">
                    <a href="{{ route('admin.productos.create') }}"
                       class="flex min-h-[44px] w-full items-center justify-center gap-2 rounded-md bg-[#243c78] px-4 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-[#1b2d5c]">
                        + Nuevo producto
                    </a>
                    <a href="{{ route('admin.categorias.create') }}"
                       class="flex min-h-[44px] w-full items-center justify-center gap-2 rounded-md border border-slate-300 bg-white px-4 py-2.5 text-xs font-bold text-slate-700 shadow-sm hover:bg-slate-50">
                        + Nueva categoría
                    </a>
                    <a href="{{ route('catalogo.index') }}" target="_blank" rel="noopener"
                       class="flex min-h-[40px] w-full items-center justify-center gap-2 rounded-md border border-[#243c78]/25 bg-blue-50/40 px-4 py-2 text-xs font-bold text-[#243c78] hover:bg-blue-100/60">
                        Ver catálogo en la web ↗
                    </a>
                </div>
            </div>

        </div>

    </div>
@endsection