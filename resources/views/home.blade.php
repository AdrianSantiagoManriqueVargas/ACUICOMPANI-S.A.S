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
                <a href="#catalogo"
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
@endsection