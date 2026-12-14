@extends('layouts.app')

@section('title', $producto->nombre . ' | Acuicompani S.A.S')

@section('content')

    {{-- Breadcrumb --}}
    <section class="border-b border-slate-200 bg-[#f6f8fa] py-5">
        <div class="mx-auto max-w-[1240px] px-5 sm:px-8">
            <nav class="flex flex-wrap items-center gap-2 text-sm text-slate-500">
                <a href="{{ route('catalogo.index') }}" class="transition-colors hover:text-[#243c78]">Catálogo</a>
                <span>/</span>
                <a href="{{ route('catalogo.show', $categoria->slug) }}" class="transition-colors hover:text-[#243c78]">{{ $categoria->nombre }}</a>
                <span>/</span>
                <span class="font-semibold text-[#243c78]">{{ $producto->nombre }}</span>
            </nav>
        </div>
    </section>

    {{-- Ficha del Producto --}}
    <section class="py-12 sm:py-16">
        <div class="mx-auto max-w-[1240px] px-5 sm:px-8">
            {{-- Botón volver táctil --}}
            <div class="mb-6">
                <a href="{{ route('catalogo.show', $categoria->slug) }}"
                   class="inline-flex items-center gap-2 rounded-md border border-slate-300 bg-white px-3.5 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Volver a {{ $categoria->nombre }}
                </a>
            </div>

            <div class="grid gap-6 lg:grid-cols-2 lg:items-start lg:gap-8">
                {{-- Imagen fija (independiente de la altura de la tabla) --}}
                <div class="overflow-hidden rounded-lg border border-slate-200 bg-white p-3 shadow-[0_12px_36px_rgba(27,48,91,.06)] lg:sticky lg:top-8">
                    @if ($producto->imagen)
                        <img src="{{ asset('images/' . $producto->imagen) }}" alt="{{ $producto->nombre }}" loading="lazy"
                            class="h-72 w-full rounded bg-white object-contain sm:h-96 lg:h-[460px]">
                    @else
                        <div class="grid h-72 w-full place-items-center rounded bg-[#f5f7fa] sm:h-96 lg:h-[460px]">
                            <div class="p-6 text-center">
                                <svg aria-hidden="true" class="mx-auto h-12 w-12 text-[#243c78]/30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="3" width="18" height="18" rx="2"/>
                                    <circle cx="8.5" cy="8.5" r="1.5"/>
                                    <path d="m21 15-5-5L5 21"/>
                                </svg>
                                <p class="mt-2 text-sm font-semibold text-[#243c78]/50">Imagen de referencia próximamente</p>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Especificaciones e Información --}}
                <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-[0_12px_36px_rgba(27,48,91,.06)] sm:p-9">
                    {{-- Nombre del producto --}}
                    <p class="text-xs font-bold uppercase tracking-wider text-[#e5322d]">{{ $categoria->nombre }}</p>
                    <h1 class="mt-1 text-2xl font-bold text-[#172443] sm:text-3xl">{{ $producto->nombre }}</h1>

                    @if ($producto->descripcion)
                        <p class="mt-4 text-sm leading-relaxed text-slate-600 sm:text-base">{{ $producto->descripcion }}</p>
                    @endif

                    {{-- Tabla técnica de medidas --}}
                    @if ($producto->medidas->isNotEmpty())
                        <div class="mt-6">
                            <h2 class="mb-2.5 text-xs font-bold uppercase tracking-wider text-slate-500">Medidas y capacidades disponibles</h2>
                            <div class="overflow-x-auto rounded-md border border-slate-200">
                                <table class="w-full text-left text-sm">
                                    <thead class="bg-[#243c78] text-white">
                                        <tr>
                                            <th class="px-4 py-2.5 font-semibold">Diámetro (m)</th>
                                            <th class="px-4 py-2.5 font-semibold">Capacidad</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @foreach ($producto->medidas as $medida)
                                            <tr class="odd:bg-[#f6f8fa]">
                                                <td class="px-4 py-2.5 font-medium text-slate-800">{{ number_format($medida->diametro, 2) }} m</td>
                                                <td class="px-4 py-2.5 font-medium text-slate-800">
                                                    {{ number_format($medida->capacidad, 0, ',', '.') }} {{ $medida->unidad_capacidad ?: 'L' }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @else
                        <div class="mt-6 rounded-md border border-slate-200 bg-slate-50 p-4">
                            <p class="text-xs font-medium text-slate-600">
                                Las dimensiones y especificaciones técnicas de este producto se adaptan a las necesidades particulares de cada proyecto o instalación.
                            </p>
                        </div>
                    @endif

                    {{-- Botón CTA Cotización WhatsApp --}}
                    <div class="mt-8 border-t border-slate-100 pt-6">
                        <a href="https://wa.me/573143966768?text={{ urlencode('Hola, me interesa cotizar el producto: ' . $producto->nombre . ' (Categoría: ' . $categoria->nombre . ')') }}"
                           target="_blank" rel="noopener"
                           class="inline-flex min-h-[48px] w-full items-center justify-center gap-2 rounded-md border border-[#075E54] bg-[#075E54] px-6 py-3.5 text-base font-bold text-white shadow-sm transition-colors hover:bg-[#064c44] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#075E54] sm:w-auto">
                            <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12.04 2c-5.46 0-9.9 4.44-9.9 9.9 0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22h.01c5.46 0 9.9-4.44 9.9-9.9S17.5 2 12.04 2Zm0 18.1h-.01a8.2 8.2 0 0 1-4.18-1.14l-.3-.18-3.12.82.83-3.04-.19-.31a8.2 8.2 0 0 1-1.26-4.35c0-4.54 3.7-8.24 8.24-8.24 2.2 0 4.27.86 5.83 2.42a8.19 8.19 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24Zm4.52-6.17c-.25-.12-1.47-.72-1.69-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.04-.38-1.98-1.22-.73-.65-1.23-1.45-1.37-1.7-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.43.12-.14.17-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.56-1.35-.77-1.85-.2-.48-.41-.42-.56-.42-.14 0-.31-.01-.47-.01-.17 0-.43.06-.66.31-.23.25-.86.84-.86 2.05 0 1.21.88 2.38 1 2.54.12.17 1.73 2.64 4.19 3.7.59.25 1.04.4 1.4.52.59.19 1.12.16 1.54.1.47-.07 1.47-.6 1.68-1.18.21-.58.21-1.08.15-1.18-.06-.1-.22-.17-.47-.29Z"/>
                            </svg>
                            Cotizar por WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection