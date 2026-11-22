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
                <h2 class="mb-5 text-[2rem] font-extrabold tracking-tight text-[#e5322d] sm:text-[2.35rem]">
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

    {{-- Soluciones: grilla estática profesional --}}
    <section id="catalogo" class="bg-[#eef3f6] py-20 sm:py-28">
        <div class="mx-auto max-w-[1240px] px-5 sm:px-8">

            <div class="mb-14 flex flex-col gap-5 border-b border-[#243c78]/12 pb-10 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="mb-3 text-[0.68rem] font-semibold tracking-[0.22em] text-[#e5322d]">PRODUCTOS Y SERVICIOS</p>
                    <h2 class="text-4xl font-bold tracking-tight text-[#20366f] sm:text-5xl">Nuestras soluciones</h2>
                </div>
                <p class="max-w-[380px] text-sm leading-7 text-slate-600">
                    Infraestructura, equipos y acompañamiento técnico para proyectos acuícolas y agrícolas.
                </p>
            </div>

            <div class="grid gap-6 sm:grid-cols-2">
                @foreach ($soluciones as $index => $solucion)
                    <a href="{{ route('catalogo.show', $solucion->slug) }}"
                       class="group flex flex-col overflow-hidden rounded-lg border border-slate-200 bg-white shadow-[0_8px_28px_rgba(27,48,91,.07)] transition-all duration-300 hover:-translate-y-1 hover:border-[#73a9c7]">
                        <div class="relative h-56 overflow-hidden bg-[#f5f7fa]">
                            @if ($solucion->imagen)
                                <img src="{{ asset('images/' . $solucion->imagen) }}"
                                    alt="{{ $solucion->nombre }}" loading="lazy"
                                    class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]">
                            @else
                                <div class="grid h-full place-items-center">
                                    <p class="text-xs font-semibold text-[#243c78]/40">Imagen próximamente</p>
                                </div>
                            @endif
                            <span class="absolute left-5 bottom-5 inline-block rounded bg-[#172443]/80 px-3 py-1 text-[0.65rem] font-bold tracking-[0.18em] text-white">
                                0{{ $index + 1 }}
                            </span>
                        </div>
                        <div class="flex flex-1 flex-col p-7 sm:p-8">
                            <h3 class="text-xl font-bold text-[#20366f] group-hover:text-[#e5322d] transition-colors">{{ $solucion->nombre }}</h3>
                            <p class="mt-3 flex-1 text-sm leading-7 text-slate-600">{{ $solucion->descripcion }}</p>
                            <span class="mt-5 inline-flex items-center gap-2 text-xs font-bold tracking-[0.12em] text-[#e5322d]">
                                VER PRODUCTOS
                                <x-arrow-icon />
                            </span>
                        </div>
                    </a>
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
                    <h2 class="max-w-[520px] text-4xl leading-[1.12] font-extrabold tracking-tight text-[#20366f] sm:text-5xl">
                        ¿Por qué elegir nuestras soluciones?
                    </h2>
                    <p class="mt-6 max-w-[480px] text-base leading-7 font-normal text-slate-600">
                        Tecnología y soluciones pensadas para responder a las necesidades de su proyecto.
                    </p>
                </div>

                <div class="grid gap-x-8 gap-y-10 sm:grid-cols-2">
                    {{-- Valor 1 --}}
                    <article class="relative border-t border-[#243c78]/15 pt-6">
                        <span class="mb-5 grid h-11 w-11 place-items-center rounded-lg bg-[#e9eefb] text-[#31528f]">
                            <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="4" /><path d="M12 3v2M12 19v2M3 12h2M19 12h2M5.6 5.6 7 7M17 17l1.4 1.4M5.6 18.4 7 17M17 7l1.4-1.4" />
                            </svg>
                        </span>
                        <h3 class="text-lg font-bold text-[#20366f]">Innovación sostenible</h3>
                        <p class="mt-3 text-sm leading-6 font-normal text-slate-600">Integración de energía solar y tecnología para optimizar procesos hídricos y acuícolas.</p>
                    </article>

                    {{-- Valor 2 --}}
                    <article class="relative border-t border-[#243c78]/15 pt-6">
                        <span class="mb-5 grid h-11 w-11 place-items-center rounded-lg bg-[#e9eefb] text-[#31528f]">
                            <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 3 5 6v5c0 4.8 2.8 8 7 10 4.2-2 7-5.2 7-10V6Z" /><path d="m9.5 12 1.7 1.7 3.5-4" />
                            </svg>
                        </span>
                        <h3 class="text-lg font-bold text-[#20366f]">Calidad y garantía</h3>
                        <p class="mt-3 text-sm leading-6 font-normal text-slate-600">Estándares rigurosos en soldadura e instalación de geomembranas y equipos.</p>
                    </article>

                    {{-- Valor 3 --}}
                    <article class="relative border-t border-[#243c78]/15 pt-6">
                        <span class="mb-5 grid h-11 w-11 place-items-center rounded-lg bg-[#e9eefb] text-[#31528f]">
                            <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 3s6 6.2 6 10.5a6 6 0 0 1-12 0C6 9.2 12 3 12 3Z" />
                            </svg>
                        </span>
                        <h3 class="text-lg font-bold text-[#20366f]">Compromiso ambiental</h3>
                        <p class="mt-3 text-sm leading-6 font-normal text-slate-600">Promoción del uso eficiente del agua y energías limpias.</p>
                    </article>

                    {{-- Valor 4 --}}
                    <article class="relative border-t border-[#243c78]/15 pt-6">
                        <span class="mb-5 grid h-11 w-11 place-items-center rounded-lg bg-[#e9eefb] text-[#31528f]">
                            <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14.5 6.5a4 4 0 0 0-5 5L4 17l3 3 5.5-5.5a4 4 0 0 0 5-5l-2.7 2.7-3-3Z" /><path d="m5.5 18.5 1-1" />
                            </svg>
                        </span>
                        <h3 class="text-lg font-bold text-[#20366f]">Acompañamiento técnico</h3>
                        <p class="mt-3 text-sm leading-6 font-normal text-slate-600">Asesoría personalizada para asegurar el éxito operativo de cada cliente.</p>
                    </article>
                </div> {{-- Cierra los 4 valores --}}
            </div> {{-- Cierra la cuadrícula de 2 columnas --}}

            {{-- Banner CTA que ahora sí abarca todo el ancho completo --}}
            <div class="relative mt-16 overflow-hidden rounded-xl bg-[#20366f] px-7 py-9 shadow-[0_18px_48px_rgba(31,54,111,.18)] sm:px-10 lg:px-12">
                <div class="absolute inset-0 bg-[linear-gradient(110deg,rgba(32,54,111,.98)_0%,rgba(42,74,137,.92)_58%,rgba(103,164,194,.72)_100%)]"></div>
                <div class="absolute -right-24 -top-20 h-60 w-60 skew-x-[-12deg] border-l-[24px] border-white/10 bg-white/[0.04]"></div>
                
                <div class="relative flex flex-col gap-7 sm:flex-row sm:items-center sm:justify-between">
                    <h3 class="max-w-[650px] text-2xl font-bold text-white sm:text-3xl">
                        ¿Desea conocer más sobre nuestros productos?
                    </h3>
                    <a href="{{ route('catalogo.index') }}"
                       class="inline-flex min-h-[48px] shrink-0 items-center justify-center gap-3 rounded-md bg-[#e5322d] px-6 text-xs font-bold tracking-[0.12em] text-white shadow-[0_10px_24px_rgba(12,27,62,.2)] transition-transform hover:-translate-y-0.5">
                        EXPLORAR CATÁLOGO
                        <x-arrow-icon />
                    </a>
                </div>
            </div>

        </div> {{-- Cierra el contenedor central --}}
    </section>
@endsection