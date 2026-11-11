@extends('layouts.app')

@section('title', $producto->nombre . ' | Acuicompani S.A.S')

@section('content')
    {{-- Breadcrumb --}}
    <section class="border-b border-slate-200 bg-[#f6f8fa] py-6">
        <div class="mx-auto max-w-[1240px] px-5 sm:px-8">
            <nav class="flex flex-wrap items-center gap-2 text-sm text-slate-500">
                <a href="{{ url('/catalogo') }}" class="transition-colors hover:text-[#243c78]">Catálogo</a>
                <span>/</span>
                <a href="{{ url('/catalogo/' . $categoria->slug) }}" class="transition-colors hover:text-[#243c78]">{{ $categoria->nombre }}</a>
                <span>/</span>
                <span class="font-semibold text-[#243c78]">{{ $producto->nombre }}</span>
            </nav>
        </div>
    </section>

    {{-- Producto --}}
    <section class="py-14 sm:py-20">
        <div class="mx-auto max-w-[1280px] px-5 sm:px-8">
            <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-[0_12px_36px_rgba(27,48,91,.06)] lg:grid lg:grid-cols-2">
                {{-- Imagen --}}
                <div>
                    @if ($producto->imagen)
                        <img src="{{ asset('images/' . $producto->imagen) }}" alt="{{ $producto->nombre }}" loading="lazy"
                            class="h-72 w-full object-cover sm:h-96 lg:h-full">
                    @else
                        <div class="grid h-72 w-full place-items-center bg-[#f5f7fa] sm:h-96 lg:h-full">
                            <p class="text-xs font-semibold text-[#243c78]/50">Imagen próximamente</p>
                        </div>
                    @endif
                </div>

                {{-- Info --}}
                <div class="p-6 sm:p-9">
                    <h1 class="text-2xl font-bold text-[#172443] sm:text-3xl">{{ $producto->nombre }}</h1>

                    @if ($producto->descripcion)
                        <p class="mt-3 text-sm leading-6 text-slate-600 sm:text-base">{{ $producto->descripcion }}</p>
                    @endif

                    @if ($producto->medidas->isNotEmpty())
                        <div class="mt-6 overflow-x-auto rounded-md border border-slate-200">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-[#243c78] text-white">
                                    <tr>
                                        <th class="px-4 py-2 font-semibold">Diámetro (m)</th>
                                        <th class="px-4 py-2 font-semibold">Capacidad (L)</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($producto->medidas as $medida)
                                        <tr class="odd:bg-[#f6f8fa]">
                                            <td class="px-4 py-2 text-slate-700">{{ number_format($medida->diametro, 2) }}</td>
                                            <td class="px-4 py-2 text-slate-700">{{ number_format($medida->capacidad, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                    <a href="https://wa.me/573143966768?text={{ urlencode('Hola, quiero cotizar: ' . $producto->nombre) }}"
                    target="_blank" rel="noopener"
                    class="mt-7 inline-flex w-full items-center justify-center gap-2 rounded-md border border-[#075E54] bg-[#075E54] px-6 py-3.5 text-base font-bold text-white transition-colors hover:bg-[#064c44] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#075E54] sm:w-auto">
                        <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12.04 2c-5.46 0-9.9 4.44-9.9 9.9 0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22h.01c5.46 0 9.9-4.44 9.9-9.9S17.5 2 12.04 2Zm0 18.1h-.01a8.2 8.2 0 0 1-4.18-1.14l-.3-.18-3.12.82.83-3.04-.19-.31a8.2 8.2 0 0 1-1.26-4.35c0-4.54 3.7-8.24 8.24-8.24 2.2 0 4.27.86 5.83 2.42a8.19 8.19 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24Zm4.52-6.17c-.25-.12-1.47-.72-1.69-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.04-.38-1.98-1.22-.73-.65-1.23-1.45-1.37-1.7-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.43.12-.14.17-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.56-1.35-.77-1.85-.2-.48-.41-.42-.56-.42-.14 0-.31-.01-.47-.01-.17 0-.43.06-.66.31-.23.25-.86.84-.86 2.05 0 1.21.88 2.38 1 2.54.12.17 1.73 2.64 4.19 3.7.59.25 1.04.4 1.4.52.59.19 1.12.16 1.54.1.47-.07 1.47-.6 1.68-1.18.21-.58.21-1.08.15-1.18-.06-.1-.22-.17-.47-.29Z"/>
                        </svg>
                        Cotizar por WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection