@php
    $navItems = [
        ['label' => 'INICIO',    'href' => url('/'),            'active' => request()->is('/')],
        ['label' => 'NOSOTROS',  'href' => url('/nosotros'),    'active' => request()->is('nosotros')],
        ['label' => 'CATÁLOGO',  'href' => url('/catalogo'),       'active' => request()->is('catalogo*')],
        ['label' => 'CONTACTO',  'href' => url('/') . '#contacto', 'active' => false],
    ];
@endphp

<header class="relative z-20 border-b border-slate-200/80 bg-white">
    <div class="mx-auto flex h-22 max-w-310 items-center justify-between px-5 sm:px-8">
        <a href="{{ url('/') }}" class="flex items-center gap-3" aria-label="Acuicompani, inicio">
            <span class="text-[#e5322d]">
                <x-fish-mark />
            </span>
            <span class="leading-none">
                <span class="block text-[1.7rem] font-extrabold tracking-[-0.03em] text-[#243c78]">
                    ACUI<span class="text-[#e5322d]">COMPANI</span> S.A.S
                </span>
                <span class="mt-1 block text-[0.55rem] font-medium tracking-[0.2em] text-slate-500">
                    GENÉTICA Y TECNOLOGÍA ACUÍCOLA
                </span>
            </span>
        </a>

        {{-- Navegación principal --}}

        <nav aria-label="Navegación principal" class="hidden md:block">
            <ul class="flex items-center gap-8 lg:gap-11">
                @foreach ($navItems as $item)
                    <li>
                        <a href="{{ $item['href'] }}"
                            class="relative py-3 text-[0.72rem] font-semibold tracking-[0.18em] transition-colors hover:text-[#e5322d] {{ $item['active'] ? 'text-[#e5322d] after:absolute after:right-0 after:bottom-1 after:left-0 after:h-0.5 after:bg-[#e5322d]' : 'text-[#243c78]' }}">
                            {{ $item['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        {{-- Botones de contacto y acceso admin --}}

        <div class="hidden items-center gap-4 lg:flex">
            <a href="mailto:acuicompani@gmail.com"
                class="inline-flex items-center gap-2.5 rounded-md border border-[#243c78]/30 bg-white px-4 py-2 text-[0.68rem] font-semibold tracking-[0.14em] text-[#243c78] transition-colors hover:bg-[#243c78] hover:text-white">
                SOLICITAR INFORMACIÓN
                <x-arrow-icon />
            </a>

            @auth
                {{-- Si ya estás logueado, entra directo al dashboard --}}
                <a href="{{ route('admin.dashboard') }}"
                   class="inline-flex items-center gap-1.5 rounded-md bg-[#243c78] px-3.5 py-2 text-[0.68rem] font-bold tracking-[0.14em] text-white transition-colors hover:bg-[#1b2d5c]">
                    PANEL ADMIN
                </a>
            @else
                {{-- Si no has iniciado sesión --}}
                <a href="{{ route('login') }}"
                   title="Acceso administrativo"
                   class="inline-flex items-center gap-1.5 text-[0.68rem] font-semibold tracking-[0.14em] text-slate-500 transition-colors hover:text-[#243c78]">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    INGRESAR
                </a>
            @endauth
        </div>
        
        {{-- Botón hamburguesa para móvil --}}
        
        <a href="{{ url('/') }}#contacto"
            class="grid h-11 w-11 place-items-center rounded-full bg-[#243c78] text-white md:hidden"
            aria-label="Ir a contacto">
            <span class="flex flex-col gap-1">
                <span class="h-0.5 w-5 bg-current"></span>
                <span class="h-0.5 w-5 bg-current"></span>
                <span class="h-0.5 w-5 bg-current"></span>
            </span>
        </a>
    </div>
</header>