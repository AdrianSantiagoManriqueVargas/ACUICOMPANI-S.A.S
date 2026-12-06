@extends('layouts.app')

@section('title', 'Catálogo | Acuicompani S.A.S')

@section('content')
    {{-- Portada --}}
    <section class="relative isolate overflow-hidden bg-[#172443] py-4 sm:py-6">
        <img src="{{ asset('images/geomembrana-lago-01.jpg') }}" alt="" aria-hidden="true"
            class="absolute inset-0 h-full w-full object-cover opacity-30">
        <div class="absolute inset-0 bg-[linear-gradient(180deg,rgba(23,36,67,.55)_0%,rgba(23,36,67,.92)_100%)]"></div>

        <div class="relative mx-auto max-w-[1240px] px-5 sm:px-8">
            <p class="mb-3 text-[0.68rem] font-semibold tracking-[0.22em] text-[#e5322d]">NUESTRO CATÁLOGO</p>

            <h1 class="max-w-2xl text-3xl font-extrabold tracking-tight text-white sm:text-5xl">
                Especificaciones técnicas claras, para que elijas sin rodeos
            </h1>

            <p class="mt-4 max-w-xl text-sm leading-6 text-white/80 sm:text-base">
                Diámetro y capacidad exactos de cada tanque y estanque. Si lo que necesitas no está aquí, escríbenos y te cotizamos directo por WhatsApp.
            </p>
        </div>
    </section>

    {{-- Categorías --}}
    <section class="bg-[#eef3f6] py-14 sm:py-20">
        <div class="mx-auto max-w-[1240px] px-5 sm:px-8">
            @if ($categorias->isEmpty())
                <div class="rounded-lg border border-dashed border-slate-300 bg-white p-10 text-center">
                    <p class="text-base font-semibold text-slate-700">Pronto publicaremos nuestro catálogo de productos.</p>
                    <p class="mt-2 text-sm text-slate-500">¿Requieres una cotización inmediata? Contáctanos directamente.</p>
                    <a href="https://wa.me/573143966768" target="_blank" rel="noopener"
                       class="mt-5 inline-flex items-center gap-2 rounded-md bg-[#243c78] px-5 py-2.5 text-xs font-bold text-white hover:bg-[#1c3061]">
                        Consultar por WhatsApp
                    </a>
                </div>
            @else
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($categorias as $categoria)
                        <a href="{{ route('catalogo.show', $categoria->slug) }}"
                           class="group relative flex flex-col overflow-hidden rounded-lg border border-slate-200 bg-white shadow-[0_12px_36px_rgba(27,48,91,.06)] transition-all duration-300 hover:-translate-y-1 hover:border-[#73a9c7] hover:shadow-[0_18px_42px_rgba(27,48,91,.12)]">
                            <div class="relative h-48 overflow-hidden bg-[#f5f7fa]">
                                @if ($categoria->imagen)
                                    <img src="{{ asset('images/' . $categoria->imagen) }}"
                                         alt="{{ $categoria->nombre }}" loading="lazy"
                                         class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.04]">
                                    <div class="absolute inset-0 bg-[linear-gradient(180deg,transparent_55%,rgba(19,37,74,.46)_100%)]"></div>
                                @else
                                    <div class="grid h-full w-full place-items-center bg-[#f5f7fa] text-center">
                                        <div>
                                            <svg aria-hidden="true" class="mx-auto h-8 w-8 text-[#243c78]/40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="3" y="3" width="18" height="18" rx="2"/>
                                                <circle cx="8.5" cy="8.5" r="1.5"/>
                                                <path d="m21 15-5-5L5 21"/>
                                            </svg>
                                            <p class="mt-2 text-xs font-semibold text-[#243c78]/60">Sin imagen</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div class="flex flex-1 flex-col p-6">
                                <h2 class="text-xl font-bold text-[#20366f]">{{ $categoria->nombre }}</h2>
                                <p class="mt-2 line-clamp-3 text-sm leading-6 text-slate-600">{{ $categoria->descripcion }}</p>
                                <span class="mt-auto inline-flex items-center gap-2 pt-5 text-xs font-bold tracking-[0.12em] text-[#e5322d]">
                                    VER PRODUCTOS
                                    <x-arrow-icon />
                                </span>
                            </div>
                            <div class="absolute bottom-0 left-0 h-1 w-0 bg-[#e5322d] transition-all duration-300 group-hover:w-full"></div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection