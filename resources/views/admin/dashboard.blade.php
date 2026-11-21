@extends('layouts.admin')

@section('title', 'Panel administrativo | Acuicompani S.A.S')

@section('content')
    {{-- Saludo y bienvenida --}}
    <div>
        <h1 class="text-2xl font-bold text-[#172443]">Bienvenido, {{ auth()->user()->name }}</h1>
        <p class="mt-1 text-sm text-slate-600">Panel de control y catálogo de Acuicompani S.A.S.</p>
    </div>

    {{-- 1. Tarjetas de métricas principales --}}
    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <a href="{{ route('admin.categorias.index') }}"
           class="group rounded-lg border border-slate-200 bg-white p-5 shadow-sm transition-all hover:border-[#243c78] hover:shadow-md">
            <div class="flex items-center justify-between text-slate-500">
                <span class="text-xs font-bold uppercase tracking-wider">Categorías</span>
                <span class="text-xs text-[#243c78] group-hover:underline">Ver listado →</span>
            </div>
            <p class="mt-3 text-3xl font-extrabold text-[#20366f]">{{ $resumen['categorias'] }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ $resumen['categorias_activas'] }} visibles en el catálogo</p>
        </a>

        <a href="{{ route('admin.productos.index') }}"
           class="group rounded-lg border border-slate-200 bg-white p-5 shadow-sm transition-all hover:border-[#243c78] hover:shadow-md">
            <div class="flex items-center justify-between text-slate-500">
                <span class="text-xs font-bold uppercase tracking-wider">Productos</span>
                <span class="text-xs text-[#243c78] group-hover:underline">Ver listado →</span>
            </div>
            <p class="mt-3 text-3xl font-extrabold text-[#20366f]">{{ $resumen['productos'] }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ $resumen['productos_activos'] }} visibles en el catálogo</p>
        </a>

        <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Medidas técnicas</span>
            <p class="mt-3 text-3xl font-extrabold text-[#20366f]">{{ $resumen['medidas'] }}</p>
            <p class="mt-1 text-xs text-slate-500">Diámetros y capacidades registrados</p>
        </div>
    </div>

    {{-- 2. Distribución en 2 columnas --}}
    <div class="mt-8 grid gap-8 lg:grid-cols-[1.4fr_1fr]">

        {{-- COLUMNA IZQUIERDA: Últimos productos modificados --}}
        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <h2 class="text-base font-bold text-[#172443]">Últimos productos editados</h2>
                    <p class="text-xs text-slate-500">Actividad reciente en el inventario</p>
                </div>
                <a href="{{ route('admin.productos.index') }}" 
                   class="text-xs font-semibold text-[#243c78] hover:underline">
                    Ver todos →
                </a>
            </div>

            <div class="mt-4 divide-y divide-slate-100">
                @forelse ($ultimosProductos as $prod)
                    <div class="flex items-center justify-between py-3.5 gap-3">
                        <div class="flex items-center gap-3.5 min-w-0">
                            @if ($prod->imagen)
                                <img src="{{ asset('images/' . $prod->imagen) }}" alt="" 
                                     class="h-12 w-12 shrink-0 rounded-md border border-slate-200 object-cover">
                            @else
                                <div class="grid h-12 w-12 shrink-0 place-items-center rounded-md bg-slate-100 text-slate-400">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            @endif

                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-[#172443]">{{ $prod->nombre }}</p>
                                <p class="text-xs text-slate-500">
                                    {{ $prod->categoria->nombre ?? 'Sin categoría' }} · {{ $prod->updated_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>

                        {{-- Botón táctil cómodo para móvil y PC --}}
                        <a href="{{ route('admin.productos.edit', $prod) }}"
                           class="inline-flex shrink-0 items-center gap-1 rounded-md border border-slate-300 bg-white px-3.5 py-2 text-xs font-bold text-[#243c78] shadow-sm transition-colors hover:bg-slate-50 active:bg-slate-100">
                            Editar
                        </a>
                    </div>
                @empty
                    <p class="py-6 text-center text-sm text-slate-500">Aún no hay productos registrados.</p>
                @endforelse
            </div>
        </div>

        {{-- COLUMNA DERECHA: Pendientes y Accesos Rápidos --}}
        <div class="space-y-6">

            {{-- Pendientes del catálogo --}}
            <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500">Pendientes del catálogo</h2>

                @if ($alertas['productos_sin_imagen'] === 0 && $alertas['productos_sin_medidas'] === 0)
                    <div class="mt-4 flex items-center gap-3 rounded-md border border-emerald-200 bg-emerald-50 p-4 text-xs font-medium text-emerald-800">
                        <svg class="h-5 w-5 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>¡Todo al día! Todos los productos tienen foto y medidas técnicas.</span>
                    </div>
                @else
                    <div class="mt-4 space-y-3">
                        @if ($alertas['productos_sin_imagen'] > 0)
                            <div class="flex items-center justify-between gap-3 rounded-md border border-amber-200 bg-amber-50/80 p-3.5">
                                <div class="text-xs text-amber-900">
                                    <p class="font-bold">{{ $alertas['productos_sin_imagen'] }} producto(s) sin foto</p>
                                    <p class="text-[0.7rem] text-amber-700">Se ven vacíos en la web</p>
                                </div>
                                <a href="{{ route('admin.productos.index', ['filtro' => 'sin_imagen']) }}" 
                                class="rounded-md border border-amber-300 bg-white px-3.5 py-2 text-xs font-bold text-amber-900 shadow-sm transition-colors hover:bg-amber-100">
                                    Revisar
                                </a>
                            </div>
                        @endif

                        @if ($alertas['productos_sin_medidas'] > 0)
                            <div class="flex items-center justify-between gap-3 rounded-md border border-amber-200 bg-amber-50/80 p-3.5">
                                <div class="text-xs text-amber-900">
                                    <p class="font-bold">{{ $alertas['productos_sin_medidas'] }} sin medidas</p>
                                    <p class="text-[0.7rem] text-amber-700">No tienen tabla técnica</p>
                                </div>
                                <a href="{{ route('admin.productos.index', ['filtro' => 'sin_medidas']) }}" 
                                class="rounded-md border border-amber-300 bg-white px-3.5 py-2 text-xs font-bold text-amber-900 shadow-sm transition-colors hover:bg-amber-100">
                                    Revisar
                                </a>
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            {{-- 3. Radiografía rápida: Productos por categoría --}}
            <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-3">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500">Productos por categoría</h2>
                    <a href="{{ route('admin.categorias.index') }}" class="text-xs font-semibold text-[#243c78] hover:underline">
                        Administrar →
                    </a>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse ($categoriasConteo as $cat)
                        {{-- Al presionar una categoría, te lleva al listado filtrado por esa categoría --}}
                        <a href="{{ route('admin.productos.index', ['categoria_id' => $cat->id]) }}"
                           class="flex items-center justify-between py-2.5 px-2 rounded-md transition-colors hover:bg-slate-50 group">
                            <span class="text-xs font-medium text-slate-700 group-hover:text-[#243c78] truncate">
                                {{ $cat->nombre }}
                            </span>
                            <span class="shrink-0 rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-bold text-slate-600 group-hover:bg-[#243c78] group-hover:text-white transition-colors">
                                {{ $cat->productos_count }}
                            </span>
                        </a>
                    @empty
                        <p class="py-2 text-xs text-slate-500">No hay categorías registradas.</p>
                    @endforelse
                </div>
            </div>

            {{-- Accesos rápidos --}}
            <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-4">Accesos rápidos</h2>
                <div class="space-y-2.5">
                    <a href="{{ route('admin.productos.create') }}"
                       class="flex w-full items-center justify-center gap-2 rounded-md bg-[#243c78] px-4 py-3 text-sm font-bold text-white shadow-sm transition-colors hover:bg-[#1b2d5c]">
                        + Nuevo producto
                    </a>
                    <a href="{{ route('admin.categorias.create') }}"
                       class="flex w-full items-center justify-center gap-2 rounded-md border border-slate-300 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 shadow-sm transition-colors hover:bg-slate-50">
                        + Nueva categoría
                    </a>
                    <a href="{{ route('catalogo.index') }}" target="_blank" rel="noopener"
                       class="flex w-full items-center justify-center gap-2 rounded-md border border-[#243c78]/25 bg-blue-50/40 px-4 py-2.5 text-xs font-bold text-[#243c78] transition-colors hover:bg-blue-100/60">
                        Ver catálogo en la web ↗
                    </a>
                </div>
            </div>

        </div>

    </div>
@endsection