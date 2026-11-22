@extends('layouts.app')

@section('title', 'Página no encontrada | Acuicompani S.A.S')

@section('content')
    <section class="flex min-h-[60vh] items-center justify-center bg-white px-5 py-20 text-center sm:px-8">
        <div class="max-w-md">
            <span class="text-xs font-bold tracking-[0.2em] text-[#e5322d]">ERROR 404</span>
            <h1 class="mt-2 text-3xl font-extrabold text-[#172443] sm:text-4xl">Página no encontrada</h1>
            <p class="mt-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                La sección o el producto que estás buscando no existe o ha sido reubicado en nuestro catálogo.
            </p>

            <div class="mt-8 flex flex-wrap justify-center gap-4">
                <a href="{{ route('inicio') }}"
                   class="inline-flex min-h-[44px] items-center justify-center rounded-md border border-slate-300 bg-white px-5 text-sm font-semibold text-slate-700 shadow-sm transition-colors hover:bg-slate-50">
                    Ir al Inicio
                </a>
                <a href="{{ route('catalogo.index') }}"
                   class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-md bg-[#243c78] px-5 text-sm font-bold text-white shadow-sm transition-colors hover:bg-[#1b2d5c]">
                    Ver Catálogo
                    <x-arrow-icon />
                </a>
            </div>
        </div>
    </section>
@endsection