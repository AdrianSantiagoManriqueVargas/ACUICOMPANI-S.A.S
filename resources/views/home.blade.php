@extends('layouts.app')

@section('title', 'Inicio | Acuicompani S.A.S')

@section('content')
    {{-- Portada --}}
    <section id="inicio" class="relative isolate min-h-[390px] overflow-hidden bg-[#edf3f7] sm:min-h-[470px]">
        <img src="{{ asset('images/fondo-peces.png') }}" alt=""
             class="absolute inset-0 -z-30 h-full w-full object-cover">
        <div class="absolute inset-0 -z-20 bg-[linear-gradient(90deg,rgba(255,255,255,.58)_0%,rgba(255,255,255,.42)_42%,rgba(60,100,146,.48)_72%,rgba(35,58,117,.92)_100%)]"></div>
        <div class="pointer-events-none absolute -right-24 -top-[10%] -z-10 h-[120%] w-[52%] skew-x-[-10deg] border-l-[18px] border-[#89bed4]/55 bg-[linear-gradient(90deg,rgba(104,164,194,.42)_0%,rgba(60,96,153,.58)_48%,rgba(30,48,105,.74)_100%)]"></div>

        <div class="mx-auto flex min-h-[390px] max-w-[1240px] items-center justify-center px-5 py-8 sm:min-h-[470px] sm:justify-between sm:px-8">
            <img src="{{ asset('images/logo-acuicompani.png') }}"
                 alt="Acuicompani, genética y tecnología acuícola"
                 class="w-full max-w-[400px] object-contain drop-shadow-[0_10px_14px_rgba(20,38,73,.38)] sm:max-w-[470px]">

            <div class="relative z-10 hidden max-w-[300px] pr-5 lg:block">
                <p class="text-[0.66rem] font-semibold tracking-[0.24em] text-[#b8dcec]">
                    TODO PARA SU PROYECTO
                </p>
                <p class="mt-5 text-3xl leading-tight font-bold text-white">
                    Genética, equipos y experiencia para crecer.
                </p>
                <div class="mt-8 h-px w-16 bg-[#e5322d]"></div>
            </div>
        </div>
    </section>

    {{-- Introducción --}}
    <section class="relative overflow-hidden bg-white py-16 sm:py-20">
        <div class="pointer-events-none absolute -left-24 top-1/2 h-56 w-56 -translate-y-1/2 rounded-full border-[38px] border-[#eaf4f8]"></div>
        <div class="relative mx-auto grid max-w-[1240px] gap-10 px-5 sm:px-8 lg:grid-cols-[1fr_290px] lg:items-end lg:gap-20">
            <div>
                <h2 class="mb-5 text-[2rem] font-extrabold tracking-[0.04em] text-[#e5322d] sm:text-[2.35rem]">
                    SOLUCIONES PARA EL SECTOR ACUÍCOLA Y AGRÍCOLA
                </h2>
                <p class="max-w-[850px] text-[1.05rem] leading-8 font-normal text-[#20366f] sm:text-[1.2rem]">
                    Diseñamos e instalamos infraestructura hídrica con geomembranas,
                    tecnología de aireación, control de calidad del agua y energía solar
                    fotovoltaica para proyectos acuícolas y agrícolas.
                </p>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row lg:flex-col">
                <a href="{{ url('/catalogo') }}"
                   class="flex min-h-14 items-center justify-between gap-8 rounded-md bg-[#e5322d] px-6 text-[0.72rem] font-bold tracking-[0.16em] text-white shadow-[0_12px_26px_rgba(229,50,45,.2)] transition-transform hover:-translate-y-0.5">
                    VER CATÁLOGO
                    <x-arrow-icon />
                </a>
                <a href="#contacto"
                   class="flex min-h-14 items-center justify-between gap-8 rounded-md border border-[#243c78]/20 bg-white px-6 text-[0.72rem] font-semibold tracking-[0.16em] text-[#243c78] transition-colors hover:border-[#243c78]">
                    CONTACTO
                    <x-arrow-icon />
                </a>
            </div>
        </div>
    </section>

    {{-- Soluciones --}}
    <section id="catalogo" class="relative overflow-hidden bg-[#eef3f6] py-18 sm:py-24"
            x-data="{
                active: 0,
                total: {{ count($soluciones) }},
                prev() { this.active = (this.active - 1 + this.total) % this.total },
                next() { this.active = (this.active + 1) % this.total },
                positionClass(i) {
                    const offset = (i - this.active + this.total) % this.total;
                    if (offset === 0) return 'solution-slide--active';
                    if (offset === 1) return 'solution-slide--next';
                    if (offset === this.total - 1) return 'solution-slide--previous';
                    return 'solution-slide--hidden';
                }
            }">
        <div class="absolute right-0 top-0 h-full w-[28%] bg-[linear-gradient(140deg,transparent_45%,rgba(102,158,190,.1)_45%)]"></div>

        <div class="relative mx-auto max-w-[1240px] px-5 sm:px-8">
            <div class="mb-10 flex flex-col justify-between gap-5 border-b border-[#243c78]/15 pb-8 sm:mb-12 sm:flex-row sm:items-end">
                <div>
                    <p class="mb-3 text-[0.68rem] font-semibold tracking-[0.22em] text-[#e5322d]">PRODUCTOS Y SERVICIOS</p>
                    <h2 class="text-4xl font-extrabold tracking-[-0.02em] text-[#20366f] sm:text-5xl">Nuestras soluciones</h2>
                </div>
                <p class="max-w-[410px] text-sm leading-6 text-slate-600">Conoce nuestros productos y servicios para diferentes necesidades del sector.</p>
            </div>

            <div class="solution-carousel relative mx-auto h-[500px] max-w-[1180px] overflow-visible sm:h-[540px]"
                aria-roledescription="carrusel" aria-label="Soluciones de Acuicompani">
                <div class="absolute inset-0">
                    @foreach ($soluciones as $index => $solucion)
                        <button type="button"
                                x-bind:class="positionClass({{ $index }})"
                                x-on:click="active = {{ $index }}"
                                x-bind:aria-current="active === {{ $index }} ? 'true' : null"
                                class="solution-slide group absolute top-5 left-1/2 w-[calc(100%_-_5rem)] max-w-[680px] overflow-hidden rounded-xl border border-white/80 bg-white text-left shadow-[0_24px_70px_rgba(27,48,91,.18)]"
                                aria-label="{{ $solucion['nombre'] }}">
                            <div class="relative h-[290px] overflow-hidden sm:h-[330px]">
                                @if ($solucion['imagen'])
                                    <img src="{{ asset('images/' . $solucion['imagen']) }}" alt="{{ $solucion['alt'] }}" loading="lazy"
                                        class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.06]">
                                @else
                                    <div class="grid h-full w-full place-items-center bg-[#dce7ee]">
                                        <p class="text-xs font-semibold text-[#243c78]/50">Imagen próximamente</p>
                                    </div>
                                @endif

                                <div class="absolute inset-0 bg-[linear-gradient(180deg,transparent_48%,rgba(19,37,74,.62)_100%)]"></div>

                                <span class="absolute right-6 bottom-4 z-20 text-5xl font-semibold text-white/95">
                                    {{ $solucion['numero'] }}
                                </span>
                            </div>

                            <div class="relative min-h-[145px] p-6 sm:p-8">
                                <h3 class="text-[1.65rem] font-bold text-[#20366f] sm:text-[1.9rem]">{{ $solucion['nombre'] }}</h3>
                                <p class="mt-2 text-sm leading-6 font-normal text-slate-600">{{ $solucion['descripcion'] }}</p>
                                <div class="absolute bottom-0 left-0 h-1 w-full bg-[#e5322d]"></div>
                            </div>
                        </button>
                    @endforeach
                </div>

                <button type="button" x-on:click="prev()"
                        class="absolute top-1/2 left-2 z-40 grid h-12 w-12 -translate-y-1/2 place-items-center rounded-full border border-white/70 bg-[#20366f]/90 text-white shadow-lg backdrop-blur-sm transition-transform hover:scale-110 sm:left-6"
                        aria-label="Solución anterior">
                    <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 20 20" fill="none">
                        <path d="m12 4-6 6 6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>

                <button type="button" x-on:click="next()"
                        class="absolute top-1/2 right-2 z-40 grid h-12 w-12 -translate-y-1/2 place-items-center rounded-full border border-white/70 bg-[#20366f]/90 text-white shadow-lg backdrop-blur-sm transition-transform hover:scale-110 sm:right-6"
                        aria-label="Siguiente solución">
                    <x-arrow-icon />
                </button>
            </div>

            <div class="mt-1 flex items-center justify-center gap-2.5">
                @foreach ($soluciones as $index => $solucion)
                    <button type="button"
                            x-on:click="active = {{ $index }}"
                            x-bind:class="active === {{ $index }} ? 'w-9 bg-[#e5322d]' : 'w-2.5 bg-[#20366f]/25 hover:bg-[#20366f]/45'"
                            x-bind:aria-current="active === {{ $index }} ? 'true' : null"
                            class="h-2.5 rounded-full transition-all duration-500"
                            aria-label="Mostrar {{ $solucion['nombre'] }}">
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Valores --}}
    <section class="relative overflow-hidden bg-white py-18 sm:py-24">
        <div class="pointer-events-none absolute -left-28 top-16 h-64 w-64 rounded-full border-[42px] border-[#edf5f8]"></div>
        <div class="relative mx-auto max-w-[1240px] px-5 sm:px-8">
            <div class="grid gap-12 lg:grid-cols-[0.8fr_1.2fr] lg:gap-20">
                <div>
                    <p class="mb-4 text-[0.68rem] font-semibold tracking-[0.22em] text-[#e5322d]">
                        NUESTRO VALOR
                    </p>
                    <h2 class="max-w-[520px] text-4xl leading-[1.12] font-extrabold tracking-[-0.03em] text-[#20366f] sm:text-5xl">
                        ¿Por qué elegir nuestras soluciones?
                    </h2>
                    <p class="mt-6 max-w-[480px] text-base leading-7 font-normal text-slate-600">
                        Tecnología y soluciones pensadas para responder a las necesidades de tu proyecto.
                    </p>
                </div>

                <div class="grid gap-x-8 gap-y-10 sm:grid-cols-2">
                    @foreach ($valores as $valor)
                        <article class="relative border-t border-[#243c78]/15 pt-6">
                            <span class="mb-5 grid h-11 w-11 place-items-center rounded-lg bg-[#e9eefb] text-[#31528f]">
                                <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    {!! $valor['icono'] !!}
                                </svg>
                            </span>
                            <h3 class="text-lg font-bold text-[#20366f]">{{ $valor['titulo'] }}</h3>
                            <p class="mt-3 text-sm leading-6 font-normal text-slate-600">{{ $valor['descripcion'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>

            <div class="relative mt-16 overflow-hidden rounded-xl bg-[#20366f] px-7 py-9 shadow-[0_18px_48px_rgba(31,54,111,.18)] sm:px-10 lg:px-12">
                <div class="absolute inset-0 bg-[linear-gradient(110deg,rgba(32,54,111,.98)_0%,rgba(42,74,137,.92)_58%,rgba(103,164,194,.72)_100%)]"></div>
                <div class="absolute -right-24 -top-20 h-60 w-60 skew-x-[-12deg] border-l-[24px] border-white/10 bg-white/[0.04]"></div>
                <div class="relative flex flex-col gap-7 sm:flex-row sm:items-center sm:justify-between">
                    <h3 class="max-w-[650px] text-2xl leading-tight font-bold text-white sm:text-3xl">
                        ¿Quieres conocer más sobre nuestros productos?
                    </h3>
                    <a href="#catalogo"
                       class="inline-flex min-h-13 shrink-0 items-center justify-center gap-3 rounded-md bg-[#e5322d] px-6 text-xs font-bold tracking-[0.12em] text-white shadow-[0_10px_24px_rgba(12,27,62,.2)] transition-transform hover:-translate-y-0.5">
                        EXPLORAR CATÁLOGO
                        <x-arrow-icon />
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection