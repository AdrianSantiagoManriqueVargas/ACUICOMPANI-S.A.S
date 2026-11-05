@extends('layouts.app')

@section('title', 'Nosotros | Acuicompani S.A.S')

@section('content')
    {{-- Portada de la página --}}
    <section class="relative isolate overflow-hidden bg-[#edf3f7] py-20 sm:py-28">
        <img src="{{ asset('images/fondo-peces.png') }}" alt=""
             class="absolute inset-0 -z-20 h-full w-full object-cover opacity-55">
        <div class="absolute inset-0 -z-10 bg-[linear-gradient(90deg,rgba(255,255,255,.94)_0%,rgba(255,255,255,.8)_56%,rgba(36,60,120,.78)_100%)]"></div>
        <div class="absolute -right-24 -top-[15%] -z-10 h-[130%] w-[42%] skew-x-[-10deg] border-l-[18px] border-[#89bed4]/55 bg-[linear-gradient(90deg,rgba(104,164,194,.25),rgba(30,48,105,.72))]"></div>

        <div class="mx-auto max-w-[1240px] px-5 sm:px-8">
            <p class="mb-5 text-xs font-semibold tracking-[0.22em] text-[#e5322d]">
                CONOCE NUESTRA EMPRESA
            </p>
            <h1 class="max-w-[760px] text-5xl leading-[1.05] font-extrabold tracking-[-0.04em] text-[#20366f] sm:text-6xl">
                Nosotros
            </h1>
            <p class="mt-5 text-lg font-semibold text-[#5d97b5]">
                Genética y tecnología acuícola
            </p>
            <p class="mt-6 max-w-[720px] text-base leading-8 text-slate-600">
                Conoce Acuicompani S.A.S. y las soluciones que ofrecemos para el sector
                acuícola y agrícola, desde infraestructura hídrica hasta energía solar.
            </p>
        </div>
    </section>

    {{-- ¿Quiénes somos? --}}
    <section class="bg-[#eef3f6] py-18 sm:py-24">
        <div class="mx-auto grid max-w-[1240px] gap-12 px-5 sm:px-8 lg:grid-cols-2 lg:items-center lg:gap-20">
            {{-- Foto: cuando el cliente la envíe, reemplaza este div por:
                 <img src="{{ asset('images/equipo.jpg') }}" alt="Equipo de Acuicompani" class="h-[420px] w-full rounded-xl object-cover"> --}}
            <div class="grid h-[420px] w-full place-items-center rounded-xl border-2 border-dashed border-[#243c78]/25 bg-[#f5f7fa] text-center">
                <div>
                    <svg aria-hidden="true" class="mx-auto h-10 w-10 text-[#243c78]/40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="5" width="18" height="14" rx="2" />
                        <circle cx="9" cy="11" r="2" />
                        <path d="m21 16-5-5-8 8" />
                    </svg>
                    <p class="mt-3 text-sm font-semibold text-[#243c78]/60">Espacio para foto</p>
                    <p class="mt-1 text-xs text-slate-500">Equipo de trabajo o gerente de la empresa</p>
                </div>
            </div>

            <div>
                <p class="text-xs font-semibold tracking-[0.2em] text-[#e5322d]">PRESENTACIÓN DE LA EMPRESA</p>
                <h2 class="mt-4 text-4xl font-extrabold tracking-[-0.03em] text-[#20366f] sm:text-5xl">
                    ¿Quiénes somos?
                </h2>
                {{-- Texto provisional: reemplazar con la historia que envíe el cliente --}}
                <p class="mt-7 text-base leading-8 text-slate-600">
                    Aquí irá la historia de Acuicompani S.A.S.: cómo surgió la empresa,
                    quiénes la fundaron y cómo ha crecido en el sector acuícola.
                </p>
            </div>
        </div>
    </section>

    {{-- Misión y visión --}}
    <section class="bg-white py-18 sm:py-24">
        <div class="mx-auto grid max-w-[1240px] gap-8 px-5 sm:px-8 lg:grid-cols-2">
            <article class="rounded-xl border border-t-4 border-slate-200 border-t-[#e5322d] bg-white p-8 shadow-[0_12px_36px_rgba(27,48,91,.06)] sm:p-10">
                <p class="text-xs font-semibold tracking-[0.2em] text-[#e5322d]">LO QUE NOS MUEVE</p>
                <h2 class="mt-4 text-4xl font-extrabold tracking-[-0.03em] text-[#20366f]">Misión</h2>
                <p class="mt-6 text-base leading-8 text-slate-600">
                    Impulsar el desarrollo sostenible y la productividad acuícola y agrícola
                    mediante el diseño e instalación de infraestructura hídrica con
                    geomembranas, tecnología de aireación, control de calidad del agua e
                    iluminación y energía solar fotovoltaica, entregando a nuestros clientes
                    herramientas confiables para maximizar sus rendimientos de forma limpia
                    y eficiente.
                </p>
            </article>

            <article class="rounded-xl border border-t-4 border-slate-200 border-t-[#20366f] bg-white p-8 shadow-[0_12px_36px_rgba(27,48,91,.06)] sm:p-10">
                <p class="text-xs font-semibold tracking-[0.2em] text-[#e5322d]">HACIA DÓNDE VAMOS</p>
                <h2 class="mt-4 text-4xl font-extrabold tracking-[-0.03em] text-[#20366f]">Visión</h2>
                <p class="mt-6 text-base leading-8 text-slate-600">
                    Consolidarnos como el aliado estratégico predilecto para el sector
                    productivo y agroindustrial en soluciones de agua y energía limpia,
                    reconocidos por la excelencia técnica, la confiabilidad de nuestros
                    equipos y el acompañamiento integral a nuestros clientes.
                </p>
            </article>
        </div>
    </section>

    {{-- ¿Qué hacemos? --}}
    <section class="bg-white py-18 sm:py-24">
        <div class="mx-auto max-w-[1240px] px-5 sm:px-8">
            <div class="mb-12">
                <p class="text-xs font-semibold tracking-[0.2em] text-[#e5322d]">NUESTRO PORTAFOLIO</p>
                <h2 class="mt-4 text-4xl font-extrabold tracking-[-0.03em] text-[#20366f] sm:text-5xl">
                    ¿Qué hacemos?
                </h2>
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                @foreach ($areas as $area)
                    <article class="group grid overflow-hidden rounded-lg border border-slate-200 bg-white shadow-[0_12px_36px_rgba(27,48,91,.06)] sm:grid-cols-[180px_1fr]">
                        @if ($area['imagen'])
                            <img src="{{ asset('images/' . $area['imagen']) }}" alt="" loading="lazy"
                                class="h-52 w-full object-cover transition-transform duration-500 group-hover:scale-[1.03] sm:h-full">
                        @else
                            <div class="grid h-52 w-full place-items-center border-b-2 border-dashed border-[#243c78]/25 bg-[#f5f7fa] text-center sm:h-full sm:border-r-2 sm:border-b-0">
                                <div>
                                    <svg aria-hidden="true" class="mx-auto h-8 w-8 text-[#243c78]/40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="5" width="18" height="14" rx="2" />
                                        <circle cx="9" cy="11" r="2" />
                                        <path d="m21 16-5-5-8 8" />
                                    </svg>
                                    <p class="mt-2 text-xs font-semibold text-[#243c78]/60">Espacio para foto</p>
                                </div>
                            </div>
                        @endif
                        <div class="p-7">
                            <h3 class="text-xl font-bold text-[#20366f]">{{ $area['titulo'] }}</h3>
                            <p class="mt-3 text-sm leading-6 text-slate-600">{{ $area['descripcion'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Nuestro enfoque --}}
    <section class="relative overflow-hidden bg-[#20366f] py-18 text-white sm:py-24">
        <img src="{{ asset('images/fondo-peces.png') }}" alt=""
             class="absolute inset-0 h-full w-full object-cover opacity-[0.06]">
        <div class="relative mx-auto grid max-w-[1240px] gap-12 px-5 sm:px-8 lg:grid-cols-[1fr_1.1fr] lg:items-center">
            <div>
                <p class="text-xs font-semibold tracking-[0.2em] text-[#9bc9de]">NUESTRO ENFOQUE</p>
                <h2 class="mt-4 text-4xl font-extrabold tracking-[-0.03em] sm:text-5xl">
                    Soluciones para cada proyecto
                </h2>
            </div>
            <p class="text-base leading-8 text-white/75">
                Buscamos facilitar el acceso a productos y soluciones que respondan
                a las necesidades de cada proyecto, ofreciendo información sobre
                sus características y opciones de consulta.
            </p>
        </div>
    </section>

    {{-- Llamado final --}}
    <section class="bg-white py-18 sm:py-24">
        <div class="mx-auto max-w-[1240px] px-5 sm:px-8">
            <div class="rounded-xl border border-slate-200 bg-[#f7f9fb] px-7 py-10 sm:px-12 sm:py-12">
                <div class="flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <h2 class="text-3xl font-extrabold tracking-[-0.03em] text-[#20366f]">
                            ¿Quieres conocer nuestras soluciones?
                        </h2>
                        <p class="mt-4 max-w-[700px] text-sm leading-7 text-slate-600">
                            Explora el catálogo o comunícate con nuestro equipo para
                            consultar información sobre los productos y servicios.
                        </p>
                    </div>
                    <div class="flex flex-col gap-3 sm:flex-row">
                        <a href="{{ url('/') }}#catalogo"
                           class="inline-flex min-h-13 items-center justify-center gap-3 rounded-md bg-[#e5322d] px-6 text-xs font-bold tracking-[0.12em] text-white">
                            VER CATÁLOGO
                            <x-arrow-icon />
                        </a>
                        <a href="#contacto"
                           class="inline-flex min-h-13 items-center justify-center gap-3 rounded-md border border-[#20366f]/25 px-6 text-xs font-semibold tracking-[0.12em] text-[#20366f]">
                            CONTACTAR
                            <x-arrow-icon />
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection