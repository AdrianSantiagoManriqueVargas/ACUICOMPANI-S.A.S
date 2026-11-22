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

    {{-- Botón flotante "Volver arriba" (puro HTML) --}}
    <button id="btn-scroll-top"
            type="button"
            aria-label="Volver al inicio"
            class="fixed right-6 bottom-6 z-40 flex h-11 w-11 translate-y-4 items-center justify-center rounded-full bg-[#243c78] text-white opacity-0 shadow-lg shadow-[#243c78]/30 transition-all duration-300 hover:scale-105 hover:bg-[#1b2d5c] active:scale-95 pointer-events-none">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
        </svg>
    </button>

</body>
</html>