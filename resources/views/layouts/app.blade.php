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
</head>
<body class="flex min-h-screen flex-col bg-[#f6f8fa] text-[#172443] antialiased selection:bg-[#243c78] selection:text-white">
    @include('partials.header')

    <main class="flex-1 animate-page">
        @yield('content')
    </main>

    @include('partials.footer')
</body>
</html>