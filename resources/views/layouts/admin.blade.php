<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel administrativo | Acuicompani S.A.S')</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    {{-- Favicon SVG corporativo (Pececito Acuicompani) --}}
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
</head>
<body class="min-h-screen bg-[#f6f8fa] text-[#172443]">
    {{-- Header administrativo moderno y táctil --}}
    <header class="border-b border-slate-200 bg-white">
        {{-- Barra superior: Logo, Usuario y Salir --}}
        <div class="mx-auto flex max-w-[1240px] items-center justify-between px-3.5 py-3 sm:px-8">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 shrink-0">
                <span class="grid h-8 w-8 place-items-center rounded-md bg-[#243c78] text-white font-bold text-xs">
                    AC
                </span>
                <span class="text-sm font-bold text-[#172443] sm:text-base">
                    Acuicompani <span class="hidden text-xs font-normal text-slate-500 sm:inline">· Panel</span>
                </span>
            </a>

            <div class="flex items-center gap-2 sm:gap-3">
                <a href="{{ route('catalogo.index') }}" target="_blank" rel="noopener"
                   class="hidden items-center gap-1.5 rounded-md border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50 sm:inline-flex">
                    Ver web ↗
                </a>

                <a href="{{ route('admin.perfil.edit') }}" 
                   title="Mi Perfil"
                   class="inline-flex items-center gap-1.5 rounded-md px-2 py-1.5 text-xs font-semibold text-slate-700 transition-colors hover:bg-slate-100 hover:text-[#243c78] {{ request()->routeIs('admin.perfil.*') ? 'bg-slate-100 text-[#243c78] font-bold' : '' }}">
                    <svg class="h-4 w-4 text-slate-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span class="max-w-[90px] truncate sm:max-w-none">{{ auth()->user()->name }}</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" 
                            class="rounded-md border border-red-200 bg-red-50/50 px-2.5 py-1.5 text-xs font-bold text-red-600 hover:bg-red-100">
                        Salir
                    </button>
                </form>
            </div>
        </div>

        {{-- Barra inferior: Pestañas de navegación con scroll táctil en móvil --}}
        <div class="border-t border-slate-100 bg-[#fbfcfd]">
            <nav class="mx-auto flex max-w-[1240px] gap-2 overflow-x-auto px-3.5 py-1.5 sm:px-8">
                <a href="{{ route('admin.dashboard') }}"
                   class="inline-flex shrink-0 items-center gap-2 rounded-md px-3 py-2 text-xs font-bold transition-colors sm:text-sm
                          {{ request()->routeIs('admin.dashboard') ? 'bg-[#243c78] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-[#172443]' }}">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Inicio
                </a>

                <a href="{{ route('admin.categorias.index') }}"
                   class="inline-flex shrink-0 items-center gap-2 rounded-md px-3 py-2 text-xs font-bold transition-colors sm:text-sm
                          {{ request()->routeIs('admin.categorias.*') ? 'bg-[#243c78] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-[#172443]' }}">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                    Categorías
                </a>

                <a href="{{ route('admin.subcategorias.index') }}"
                class="inline-flex shrink-0 items-center gap-2 rounded-md px-3 py-2 text-xs font-bold transition-colors sm:text-sm
                        {{ request()->routeIs('admin.subcategorias.*') ? 'bg-[#243c78] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-[#172443]' }}">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    Subcategorías
                </a>

                <a href="{{ route('admin.productos.index') }}"
                   class="inline-flex shrink-0 items-center gap-2 rounded-md px-3 py-2 text-xs font-bold transition-colors sm:text-sm
                          {{ request()->routeIs('admin.productos.*') ? 'bg-[#243c78] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-[#172443]' }}">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    Productos
                </a>
            </nav>
        </div>
    </header>

    {{-- Contenedor con padding amigable en móvil (px-4 py-6) --}}
    <main class="mx-auto max-w-[1240px] px-3.5 py-6 sm:px-8 sm:py-10">
        @if (session('mensaje'))
            <div class="mb-6 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700">
                {{ session('mensaje') }}
            </div>
        @endif
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>