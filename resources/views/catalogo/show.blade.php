
@extends('layouts.app')

@section('title', $categoria->nombre . ' | Acuicompani S.A.S')

@section('content')
    {{-- Breadcrumb y Cabecera --}}
    <section class="border-b border-slate-200 bg-[#f6f8fa] py-6 sm:py-8">
        <div class="mx-auto max-w-[1240px] px-5 sm:px-8">
            <nav class="flex items-center gap-2 text-sm text-slate-500">
                <a href="{{ route('catalogo.index') }}" class="transition-colors hover:text-[#243c78]">Catálogo</a>
                <span>/</span>
                <span class="font-semibold text-[#243c78]">{{ $categoria->nombre }}</span>
            </nav>

            <h1 class="mt-3 text-2xl font-bold text-[#172443] sm:text-3xl">
                {{ $categoria->nombre }}
            </h1>

            @if ($categoria->descripcion)
                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-600 sm:text-base">
                    {{ $categoria->descripcion }}
                </p>
            @endif
        </div>
    </section>

    {{-- Productos y subcategorías --}}
    <section class="bg-[#fcfdfd] py-14 sm:py-20">
        <div class="mx-auto max-w-[1240px] space-y-12 px-5 sm:px-8">

            @if (
                $categoria->productos->isEmpty() &&
                $categoria->subcategorias->every(fn ($subcategoria) => $subcategoria->productos->isEmpty())
            )
                <div class="rounded-lg border border-dashed border-slate-300 bg-white p-10 text-center">
                    <p class="text-base font-semibold text-slate-700">
                        Pronto publicaremos los productos de esta categoría.
                    </p>

                    <p class="mt-2 text-sm text-slate-500">
                        Si requieres cotización de esta línea técnica, escríbenos directamente.
                    </p>

                    <div class="mt-6 flex flex-wrap justify-center gap-3">
                        <a href="{{ route('catalogo.index') }}"
                           class="inline-flex items-center gap-2 rounded-md border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                            ← Volver al catálogo
                        </a>

                        <a href="https://wa.me/573143966768" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-2 rounded-md bg-[#243c78] px-4 py-2 text-xs font-bold text-white hover:bg-[#1c3061]">
                            Consultar por WhatsApp
                        </a>
                    </div>
                </div>
            @else

                {{-- Productos asociados directamente a la categoría --}}
                @if ($categoria->productos->isNotEmpty())
                    <div>
                        @if ($categoria->subcategorias->isNotEmpty())
                            <h2 class="mb-6 text-xl font-bold text-[#172443]">
                                Otros productos
                            </h2>
                        @endif

                        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($categoria->productos as $producto)
                                <a href="{{ route('catalogo.producto', [$categoria->slug, $producto->slug]) }}"
                                   class="group relative flex flex-col overflow-hidden rounded-lg border border-slate-200 bg-white shadow-[0_12px_36px_rgba(27,48,91,.06)] transition-all duration-300 hover:-translate-y-1 hover:border-[#73a9c7] hover:shadow-[0_18px_42px_rgba(27,48,91,.12)]">

                                    @if ($producto->imagen)
                                        <div class="aspect-[4/3] w-full overflow-hidden border-b border-slate-100 bg-white p-3">
                                            <img src="{{ asset('images/' . $producto->imagen) }}"
                                                 alt="{{ $producto->nombre }}"
                                                 loading="lazy"
                                                 class="h-full w-full object-contain transition-transform duration-500 group-hover:scale-[1.03]">
                                        </div>
                                    @else
                                        <div class="grid aspect-[4/3] w-full place-items-center border-b border-slate-100 bg-[#f5f7fa] text-center">
                                            <div>
                                                <svg aria-hidden="true" class="mx-auto h-7 w-7 text-[#243c78]/40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <rect x="3" y="3" width="18" height="18" rx="2"/>
                                                    <circle cx="8.5" cy="8.5" r="1.5"/>
                                                    <path d="m21 15-5-5L5 21"/>
                                                </svg>
                                                <p class="mt-1 text-xs font-semibold text-[#243c78]/50">
                                                    Imagen próximamente
                                                </p>
                                            </div>
                                        </div>
                                    @endif

                                    <div class="flex flex-1 flex-col p-5">
                                        <h2 class="text-base font-bold text-[#172443] group-hover:text-[#20366f]">
                                            {{ $producto->nombre }}
                                        </h2>

                                        <span class="mt-auto inline-flex items-center gap-1.5 pt-4 text-xs font-bold tracking-[0.08em] text-[#e5322d]">
                                            VER ESPECIFICACIONES <x-arrow-icon class="h-3.5 w-3.5" />
                                        </span>
                                    </div>

                                    <div class="absolute bottom-0 left-0 h-0.5 w-0 bg-[#e5322d] transition-all duration-300 group-hover:w-full"></div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Secciones de subcategorías --}}
                @foreach ($categoria->subcategorias as $subcategoria)
                    @if ($subcategoria->productos->isNotEmpty())
                        <div>
                            <h2 class="mb-6 border-b border-slate-200 pb-3 text-xl font-bold text-[#172443] sm:text-2xl">
                                {{ $subcategoria->nombre }}
                            </h2>

                            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach ($subcategoria->productos as $producto)
                                    <a href="{{ route('catalogo.producto', [$categoria->slug, $producto->slug]) }}"
                                       class="group relative flex flex-col overflow-hidden rounded-lg border border-slate-200 bg-white shadow-[0_12px_36px_rgba(27,48,91,.06)] transition-all duration-300 hover:-translate-y-1 hover:border-[#73a9c7] hover:shadow-[0_18px_42px_rgba(27,48,91,.12)]">

                                        @if ($producto->imagen)
                                            <div class="aspect-[4/3] w-full overflow-hidden border-b border-slate-100 bg-white p-3">
                                                <img src="{{ asset('images/' . $producto->imagen) }}"
                                                     alt="{{ $producto->nombre }}"
                                                     loading="lazy"
                                                     class="h-full w-full object-contain transition-transform duration-500 group-hover:scale-[1.03]">
                                            </div>
                                        @else
                                            <div class="grid aspect-[4/3] w-full place-items-center border-b border-slate-100 bg-[#f5f7fa] text-center">
                                                <div>
                                                    <svg aria-hidden="true" class="mx-auto h-7 w-7 text-[#243c78]/40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                        <rect x="3" y="3" width="18" height="18" rx="2"/>
                                                        <circle cx="8.5" cy="8.5" r="1.5"/>
                                                        <path d="m21 15-5-5L5 21"/>
                                                    </svg>
                                                    <p class="mt-1 text-xs font-semibold text-[#243c78]/50">
                                                        Imagen próximamente
                                                    </p>
                                                </div>
                                            </div>
                                        @endif

                                        <div class="flex flex-1 flex-col p-5">
                                            <h3 class="text-base font-bold text-[#172443] group-hover:text-[#20366f]">
                                                {{ $producto->nombre }}
                                            </h3>

                                            <span class="mt-auto inline-flex items-center gap-1.5 pt-4 text-xs font-bold tracking-[0.08em] text-[#e5322d]">
                                                VER ESPECIFICACIONES <x-arrow-icon class="h-3.5 w-3.5" />
                                            </span>
                                        </div>

                                        <div class="absolute bottom-0 left-0 h-0.5 w-0 bg-[#e5322d] transition-all duration-300 group-hover:w-full"></div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach

            @endif
        </div>
    </section>
@endsection
