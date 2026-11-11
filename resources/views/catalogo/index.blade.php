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

            <h1 class="max-w-2xl text-3xl font-extrabold tracking-[-0.02em] text-white sm:text-5xl">
                Especificaciones técnicas claras, para que elijas sin rodeos
            </h1>

            <p class="mt-4 max-w-xl text-sm leading-6 text-white/80 sm:text-base">
                Diámetro y capacidad exactos de cada tanque y estanque. Si lo que necesitas no está aquí, escríbenos y te cotizamos directo por WhatsApp.
            </p>
        </div>
    </section>

    {{-- Categorías --}}
    <section class="bg-[#eef3f6] py-18 sm:py-20">
        <div class="mx-auto max-w-[1240px] px-5 sm:px-8">
            @if ($categorias->isEmpty())
                <p class="text-base text-slate-600">Pronto publicaremos nuestro catálogo.</p>
            @else
                <div class="grid gap-5 md:grid-cols-2">
                    @foreach ($categorias as $categoria)
                        <a href="{{ url('/catalogo/' . $categoria->slug) }}"
                           class="group relative block overflow-hidden rounded-lg border border-slate-200 bg-white shadow-[0_12px_36px_rgba(27,48,91,.06)] transition-all duration-300 hover:-translate-y-1 hover:border-[#73a9c7] hover:shadow-[0_18px_42px_rgba(27,48,91,.12)]">
                            <div class="relative h-[220px] overflow-hidden bg-[#f5f7fa]">
                                @if ($categoria->imagen)
                                    <img src="{{ asset('images/' . $categoria->imagen) }}"
                                         alt="{{ $categoria->nombre }}" loading="lazy"
                                         class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.04]">
                                @endif
                                <div class="absolute inset-0 bg-[linear-gradient(180deg,transparent_55%,rgba(19,37,74,.46)_100%)]"></div>
                            </div>
                            <div class="p-7 sm:p-8">
                                <h2 class="text-[1.8rem] font-bold text-[#20366f]">{{ $categoria->nombre }}</h2>
                                <p class="mt-2 text-sm leading-6 text-slate-600">{{ $categoria->descripcion }}</p>
                                <span class="mt-5 inline-flex items-center gap-2 text-xs font-bold tracking-[0.12em] text-[#e5322d]">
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