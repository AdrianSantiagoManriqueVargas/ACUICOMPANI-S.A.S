@extends('layouts.admin')

@section('title', 'Panel administrativo | Acuicompani S.A.S')

@section('content')
    <h1 class="text-2xl font-bold">Bienvenido, {{ auth()->user()->name }}</h1>
    <p class="mt-2 text-sm text-slate-600">Resumen del catálogo.</p>

    <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        <a href="{{ route('admin.categorias.index') }}"
           class="rounded-lg border border-slate-200 bg-white p-6 shadow-[0_8px_28px_rgba(27,48,91,.06)] transition-colors hover:border-[#73a9c7]">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">Categorías</p>
            <p class="mt-3 text-4xl font-extrabold text-[#20366f]">{{ $resumen['categorias'] }}</p>
            <p class="mt-2 text-sm text-slate-600">{{ $resumen['categorias_activas'] }} activas</p>
        </a>

        <a href="{{ route('admin.productos.index') }}"
           class="rounded-lg border border-slate-200 bg-white p-6 shadow-[0_8px_28px_rgba(27,48,91,.06)] transition-colors hover:border-[#73a9c7]">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">Productos</p>
            <p class="mt-3 text-4xl font-extrabold text-[#20366f]">{{ $resumen['productos'] }}</p>
            <p class="mt-2 text-sm text-slate-600">{{ $resumen['productos_activos'] }} activos</p>
        </a>

        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-[0_8px_28px_rgba(27,48,91,.06)]">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">Medidas</p>
            <p class="mt-3 text-4xl font-extrabold text-[#20366f]">{{ $resumen['medidas'] }}</p>
            <p class="mt-2 text-sm text-slate-600">Diámetros y capacidades registrados</p>
        </div>
    </div>

    <div class="mt-10">
        <h2 class="text-sm font-semibold uppercase tracking-[0.16em] text-slate-500">Accesos rápidos</h2>
        <div class="mt-4 flex flex-wrap gap-3">
            <a href="{{ route('admin.categorias.create') }}"
               class="rounded-md bg-[#243c78] px-4 py-2.5 text-sm font-bold text-white transition-colors hover:bg-[#1b2d5c]">
                Nueva categoría
            </a>
            <a href="{{ route('admin.productos.create') }}"
               class="rounded-md bg-[#243c78] px-4 py-2.5 text-sm font-bold text-white transition-colors hover:bg-[#1b2d5c]">
                Nuevo producto
            </a>
            <a href="{{ route('catalogo.index') }}" target="_blank" rel="noopener"
               class="rounded-md border border-[#243c78] px-4 py-2.5 text-sm font-semibold text-[#243c78] transition-colors hover:bg-[#243c78] hover:text-white">
                Ver catálogo en la web ↗
            </a>
        </div>
    </div>

    <div class="mt-10 rounded-lg border border-slate-200 bg-white p-6 shadow-[0_8px_28px_rgba(27,48,91,.06)]">
        <h2 class="text-sm font-semibold uppercase tracking-[0.16em] text-slate-500">Pendientes del catálogo</h2>

        @if ($alertas['productos_sin_imagen'] === 0 && $alertas['productos_sin_medidas'] === 0)
            <p class="mt-4 text-sm text-emerald-700">Todo en orden: todos los productos tienen foto y medidas.</p>
        @else
            <ul class="mt-4 flex flex-col gap-3 text-sm">
                @if ($alertas['productos_sin_imagen'] > 0)
                    <li class="flex items-center justify-between gap-4">
                        <span class="text-slate-700">{{ $alertas['productos_sin_imagen'] }} producto(s) sin imagen</span>
                        <a href="{{ route('admin.productos.index') }}" class="font-semibold text-[#243c78] hover:underline">Revisar</a>
                    </li>
                @endif

                @if ($alertas['productos_sin_medidas'] > 0)
                    <li class="flex items-center justify-between gap-4">
                        <span class="text-slate-700">{{ $alertas['productos_sin_medidas'] }} producto(s) sin medidas</span>
                        <a href="{{ route('admin.productos.index') }}" class="font-semibold text-[#243c78] hover:underline">Revisar</a>
                    </li>
                @endif
            </ul>
        @endif
    </div>
@endsection