@extends('layouts.app')

@section('title', $categoria->nombre . ' | Acuicompani S.A.S')

@section('content')
    {{-- Breadcrumb --}}
    <section class="border-b border-slate-200 bg-[#f6f8fa] py-6">
        <div class="mx-auto max-w-[1240px] px-5 sm:px-8">
            <nav class="flex items-center gap-2 text-sm text-slate-500">
                <a href="{{ url('/catalogo') }}" class="transition-colors hover:text-[#243c78]">Catálogo</a>
                <span>/</span>
                <span class="font-semibold text-[#243c78]">{{ $categoria->nombre }}</span>
            </nav>

            <h1 class="mt-3 text-2xl font-bold text-[#172443] sm:text-3xl">{{ $categoria->nombre }}</h1>

            @if ($categoria->descripcion)
                <p class="mt-2 max-w-2xl text-sm text-slate-600 sm:text-base">{{ $categoria->descripcion }}</p>
            @endif
        </div>
    </section>

    {{-- Productos --}}
    <section class="py-14 sm:py-20">
        <div class="mx-auto max-w-[1240px] px-5 sm:px-8">
            @if ($categoria->productos->isEmpty())
                <p class="text-base text-slate-600">Pronto publicaremos los productos de esta categoría.</p>
            @else
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($categoria->productos as $producto)
                        <a href="{{ url('/catalogo/' . $categoria->slug . '/' . $producto->slug) }}"
                           class="group block overflow-hidden rounded-lg border border-slate-200 bg-white shadow-[0_12px_36px_rgba(27,48,91,.06)] transition-all duration-300 hover:-translate-y-1 hover:border-[#73a9c7] hover:shadow-[0_18px_42px_rgba(27,48,91,.12)]">
                            @if ($producto->imagen)
                                <img src="{{ asset('images/' . $producto->imagen) }}" alt="{{ $producto->nombre }}" loading="lazy"
                                     class="h-48 w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]">
                            @else
                                <div class="grid h-48 w-full place-items-center bg-[#f5f7fa]">
                                    <p class="text-xs font-semibold text-[#243c78]/50">Imagen próximamente</p>
                                </div>
                            @endif

                            <div class="p-5">
                                <h2 class="text-base font-bold text-[#172443]">{{ $producto->nombre }}</h2>
                                <span class="mt-3 inline-flex items-center gap-1.5 text-sm font-semibold text-[#243c78]">
                                    VER DETALLE <x-arrow-icon class="h-3.5 w-3.5" />
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection