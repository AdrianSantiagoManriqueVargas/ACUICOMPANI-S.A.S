<header class="relative z-30 border-b border-slate-200/80 bg-white">
    <div class="mx-auto flex h-20 max-w-[1240px] items-center justify-between px-5 sm:px-8">
        
        {{-- Logo --}}
        <a href="{{ route('inicio') }}" class="flex items-center gap-3 shrink-0" aria-label="Acuicompani, inicio">
            <img src="{{ asset('images/logo-acuicompani2.png') }}" alt="Logo Acuicompani" class="h-10 w-auto" />
            <span class="leading-none">
                <span class="block text-xl font-extrabold tracking-[-0.03em] text-[#243c78] sm:text-[1.6rem]">
                    ACUI<span class="text-[#e5322d]">COMPANI</span> S.A.S
                </span>
                <span class="mt-0.5 block text-[0.55rem] font-medium tracking-[0.2em] text-slate-500">
                    GENÉTICA Y TECNOLOGÍA ACUÍCOLA
                </span>
            </span>
        </a>

        {{-- Navegación desktop (>= 1024px) --}}
        <nav aria-label="Navegación principal" class="hidden lg:block">
            <ul class="flex items-center gap-7 xl:gap-10 text-[0.72rem] font-bold tracking-[0.18em]">
                <li>
                    <a href="{{ route('inicio') }}" 
                       class="relative py-3 transition-colors hover:text-[#e5322d] {{ request()->routeIs('inicio') ? 'text-[#e5322d] after:absolute after:right-0 after:bottom-1 after:left-0 after:h-0.5 after:bg-[#e5322d]' : 'text-[#243c78]' }}">
                        INICIO
                    </a>
                </li>
                <li>
                    <a href="{{ route('nosotros') }}" 
                       class="relative py-3 transition-colors hover:text-[#e5322d] {{ request()->routeIs('nosotros') ? 'text-[#e5322d] after:absolute after:right-0 after:bottom-1 after:left-0 after:h-0.5 after:bg-[#e5322d]' : 'text-[#243c78]' }}">
                        NOSOTROS
                    </a>
                </li>
                <li>
                    <a href="{{ route('catalogo.index') }}" 
                       class="relative py-3 transition-colors hover:text-[#e5322d] {{ request()->routeIs('catalogo.*') ? 'text-[#e5322d] after:absolute after:right-0 after:bottom-1 after:left-0 after:h-0.5 after:bg-[#e5322d]' : 'text-[#243c78]' }}">
                        CATÁLOGO
                    </a>
                </li>
                <li>
                    <a href="{{ route('inicio') }}#contacto" 
                       class="relative py-3 text-[#243c78] transition-colors hover:text-[#e5322d]">
                        CONTACTO
                    </a>
                </li>
            </ul>
        </nav>

        {{-- Botones derecha (>= 1024px) --}}
        {{-- Botón Desktop: WhatsApp directo --}}
        <div class="hidden items-center gap-4 lg:flex shrink-0">
            <a href="https://wa.me/573143966768?text={{ urlencode('Hola Acuicompani, solicito información sobre sus productos y servicios.') }}"
               target="_blank" rel="noopener"
               class="inline-flex items-center gap-2 rounded-md border border-[#243c78]/30 bg-white px-3.5 py-2 text-[0.68rem] font-bold tracking-[0.12em] text-[#243c78] transition-colors hover:bg-[#243c78] hover:text-white">
                SOLICITAR INFORMACIÓN
                <x-arrow-icon />
            </a>

            @auth
                <a href="{{ route('admin.dashboard') }}"
                   class="inline-flex items-center gap-1.5 rounded-md bg-[#243c78] px-3.5 py-2 text-[0.68rem] font-bold tracking-[0.12em] text-white transition-colors hover:bg-[#1b2d5c]">
                    PANEL ADMIN
                </a>
            @else
                <a href="{{ route('login') }}"
                   title="Acceso administrativo"
                   class="inline-flex items-center gap-1.5 text-[0.68rem] font-bold tracking-[0.12em] text-slate-500 transition-colors hover:text-[#243c78]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    INGRESAR
                </a>
            @endauth
        </div>

        {{-- Botón menú móvil con ID semántico (sin onclick en línea) --}}
        <button id="btn-menu-movil"
                type="button" 
                class="grid h-10 w-10 place-items-center rounded-md border border-slate-200 bg-slate-50 text-[#243c78] lg:hidden hover:bg-slate-100"
                aria-label="Abrir menú de navegación">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

    </div>

    {{-- Menú móvil desplegable --}}
    <div id="menu-movil" class="hidden border-t border-slate-200 bg-white px-5 py-6 shadow-xl lg:hidden">
        <ul class="flex flex-col gap-4 text-sm font-bold tracking-wider">
            <li>
                <a href="{{ route('inicio') }}" class="{{ request()->routeIs('inicio') ? 'text-[#e5322d]' : 'text-[#243c78]' }}">
                    INICIO
                </a>
            </li>
            <li>
                <a href="{{ route('nosotros') }}" class="{{ request()->routeIs('nosotros') ? 'text-[#e5322d]' : 'text-[#243c78]' }}">
                    NOSOTROS
                </a>
            </li>
            <li>
                <a href="{{ route('catalogo.index') }}" class="{{ request()->routeIs('catalogo.*') ? 'text-[#e5322d]' : 'text-[#243c78]' }}">
                    CATÁLOGO
                </a>
            </li>
            <li>
                <a href="{{ route('inicio') }}#contacto" class="text-[#243c78]">
                    CONTACTO
                </a>
            </li>
        </ul>

        <div class="mt-6 flex flex-col gap-3 border-t border-slate-100 pt-5">
            <a href="https://wa.me/573143966768?text={{ urlencode('Hola Acuicompani, solicito información sobre sus productos y servicios.') }}"
               target="_blank" rel="noopener"
               class="flex items-center justify-center gap-2 rounded-md bg-[#e5322d] py-3 text-xs font-bold tracking-widest text-white shadow-sm">
                SOLICITAR INFORMACIÓN
                <x-arrow-icon />
            </a>

            @auth
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center justify-center gap-2 rounded-md bg-[#243c78] py-2.5 text-xs font-bold text-white">
                    PANEL ADMINISTRATIVO
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="flex items-center justify-center gap-2 rounded-md border border-slate-300 py-2.5 text-xs font-bold text-[#243c78]">
                    INGRESAR AL PANEL
                </a>
            @endauth
        </div>
    </div>
</header>