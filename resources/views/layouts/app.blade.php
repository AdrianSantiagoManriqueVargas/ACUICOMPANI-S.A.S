<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Acuicompani S.A.S | Genética y Tecnología Acuícola')</title>
    
    {{-- SEO y Metadatos Corporativos --}}
    <meta name="description" content="Soluciones integrales de infraestructura, aireación, geomembranas y tecnología para proyectos acuícolas y agrícolas en Colombia.">
    <meta name="theme-color" content="#172443">

    {{-- Previsualización para WhatsApp y Redes Sociales (Open Graph) --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="Acuicompani S.A.S | Genética y Tecnología Acuícola">
    <meta property="og:description" content="Soluciones integrales de infraestructura, aireación, geomembranas y tecnología para proyectos acuícolas y agrícolas en Colombia.">
    <meta property="og:image" content="{{ asset('images/geomembrana-lago-01.jpg') }}">
    <meta property="og:locale" content="es_CO">

    {{-- Favicon SVG corporativo (Pececito Acuicompani) --}}
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    {{-- Estilos personalizados y transiciones (con versión para evitar caché) --}}
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}?v=1.1">

    {{-- Tailwind CSS Browser Runtime --}}
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    {{-- Scripts globales diferidos (sin JS en las vistas) --}}
    <script src="{{ asset('js/main.js') }}" defer></script>
</head>
<body class="flex min-h-screen flex-col bg-[#f6f8fa] text-[#172443] antialiased selection:bg-[#243c78] selection:text-white">
    @include('partials.header')

    <main class="flex-1 animate-page">
        @yield('content')
    </main>

    @include('partials.footer')

    {{-- Contenedor de Botones Flotantes (WhatsApp + Volver arriba) --}}
    <div class="fixed right-5 bottom-5 z-40 flex flex-col items-center gap-3 sm:right-6 sm:bottom-6">
        
        {{-- 1. Botón "Volver arriba" (Aparece únicamente al hacer scroll) --}}
        <button id="btn-scroll-top"
                type="button"
                aria-label="Volver al inicio"
                class="flex h-11 w-11 translate-y-4 items-center justify-center rounded-full bg-[#243c78] text-white opacity-0 shadow-lg shadow-[#243c78]/30 transition-all duration-300 hover:scale-105 hover:bg-[#1b2d5c] active:scale-95 pointer-events-none">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
            </svg>
        </button>

        {{-- 2. Botón flotante oficial de WhatsApp (Siempre visible) --}}
        <a href="https://wa.me/573143966768?text={{ urlencode('Hola Acuicompani, me gustaría recibir asesoría sobre sus productos y soluciones.') }}"
           target="_blank"
           rel="noopener"
           aria-label="Contactar por WhatsApp"
           class="group relative flex h-13 w-13 items-center justify-center rounded-full bg-[#25D366] text-white shadow-xl shadow-[#25D366]/35 transition-all duration-300 hover:scale-108 hover:bg-[#20ba5a] active:scale-95">
            <svg class="h-7 w-7 fill-white" viewBox="0 0 24 24">
                <path d="M12.04 2c-5.46 0-9.9 4.44-9.9 9.9 0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22h.01c5.46 0 9.9-4.44 9.9-9.9S17.5 2 12.04 2Zm0 18.1h-.01a8.2 8.2 0 0 1-4.18-1.14l-.3-.18-3.12.82.83-3.04-.19-.31a8.2 8.2 0 0 1-1.26-4.35c0-4.54 3.7-8.24 8.24-8.24 2.2 0 4.27.86 5.83 2.42a8.19 8.19 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24Zm4.52-6.17c-.25-.12-1.47-.72-1.69-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.04-.38-1.98-1.22-.73-.65-1.23-1.45-1.37-1.7-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.43.12-.14.17-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.56-1.35-.77-1.85-.2-.48-.41-.42-.56-.42-.14 0-.31-.01-.47-.01-.17 0-.43.06-.66.31-.23.25-.86.84-.86 2.05 0 1.21.88 2.38 1 2.54.12.17 1.73 2.64 4.19 3.7.59.25 1.04.4 1.4.52.59.19 1.12.16 1.54.1.47-.07 1.47-.6 1.68-1.18.21-.58.21-1.08.15-1.18-.06-.1-.22-.17-.47-.29Z"/>
            </svg>

            {{-- Tooltip emergente en desktop --}}
            <span class="pointer-events-none absolute right-full mr-3 hidden whitespace-nowrap rounded-md bg-[#172443] px-2.5 py-1 text-xs font-semibold text-white shadow-md transition-opacity sm:group-hover:inline-block">
                ¿En qué podemos asesorarte?
            </span>
        </a>

    </div>
    
</body>
</html>