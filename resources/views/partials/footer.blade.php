<footer id="contacto" class="relative overflow-hidden bg-[#172957] text-white">
    <div class="relative mx-auto max-w-[1240px] px-5 pt-16 sm:px-8 sm:pt-20">
        <div class="pb-10">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-3" aria-label="Acuicompani, volver al inicio">
                <span class="text-[#e5322d]">
                    <x-fish-mark />
                </span>
                <span class="text-xl font-extrabold tracking-[-0.02em]">
                    ACUI<span class="text-[#e5322d]">COMPANI</span> S.A.S.
                </span>
            </a>
            <p class="mt-3 text-sm font-medium text-[#b8d7e6]">
                Genética y tecnología acuícola
            </p>
            <p class="mt-3 max-w-[430px] text-sm leading-6 font-normal text-white/70">
                Soluciones y productos para proyectos acuícolas.
            </p>
        </div>

        <div class="grid gap-12 border-t border-white/20 py-10 md:grid-cols-2 md:gap-20">
            <nav aria-label="Navegación del pie de página">
                <h2 class="text-base font-bold text-white">Navegación</h2>
                <ul class="mt-4 space-y-3">
                    @foreach ([
                        'Inicio'   => url('/'),
                        'Nosotros' => url('/nosotros'),
                        'Catálogo' => url('/') . '#catalogo',
                        'Contacto' => url('/') . '#contacto',
                    ] as $label => $href)
                        <li>
                            <a href="{{ $href }}" class="text-sm font-normal text-white/65 transition-colors hover:text-[#8fc4dc]">
                                {{ $label }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div>
                <h2 class="text-base font-bold text-white">Contáctanos</h2>
                <ul class="mt-4 space-y-5">
                    <li class="flex items-start gap-3 text-sm leading-6 text-white/65">
                        <svg aria-hidden="true" class="mt-0.5 h-5 w-5 shrink-0 text-[#8fc4dc]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z" />
                            <circle cx="12" cy="10" r="2.5" />
                        </svg>
                        <span>Sabana de Torres, Santander</span>
                    </li>
                    <li>
                        <a href="mailto:acuicompani@gmail.com" class="flex items-center gap-3 text-sm text-white/65 transition-colors hover:text-white">
                            <svg aria-hidden="true" class="h-5 w-5 shrink-0 text-[#8fc4dc]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                <rect x="3" y="5" width="18" height="14" rx="2" />
                                <path d="m4 7 8 6 8-6" />
                            </svg>
                            acuicompani@gmail.com
                        </a>
                    </li>
                    <li>
                        <a href="tel:+573143966768" class="flex items-center gap-3 text-sm text-white/65 transition-colors hover:text-white">
                            <svg aria-hidden="true" class="h-5 w-5 shrink-0 text-[#8fc4dc]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                <path d="M8.5 3H5a2 2 0 0 0-2 2c0 8.8 7.2 16 16 16a2 2 0 0 0 2-2v-3.5l-4-1-1.5 3a13 13 0 0 1-9-9L9.5 7Z" />
                            </svg>
                            314 396 6768
                        </a>
                    </li>
                </ul>
                <a href="mailto:acuicompani@gmail.com"
                   class="mt-7 inline-flex min-h-12 items-center justify-center gap-3 rounded-md bg-[#e5322d] px-6 text-xs font-bold tracking-[0.12em] text-white shadow-[0_10px_24px_rgba(8,19,45,.24)] transition-transform hover:-translate-y-0.5">
                    CONTÁCTANOS
                    <x-arrow-icon />
                </a>
            </div>
        </div>

        <div class="flex min-h-20 items-center justify-center border-t border-white/20 py-5 text-center">
            <p class="text-xs leading-5 font-normal text-white/60">
                © {{ date('Y') }} Acuicompani S.A.S. Todos los derechos reservados.
            </p>
        </div>
    </div>
</footer>