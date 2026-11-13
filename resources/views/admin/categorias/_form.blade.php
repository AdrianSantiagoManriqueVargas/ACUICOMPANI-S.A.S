@csrf

<div class="grid gap-6 lg:grid-cols-[1fr_340px]">

    {{-- COLUMNA IZQUIERDA: Formulario principal --}}
    <div class="space-y-6">
        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm sm:p-7">
            <h2 class="mb-4 text-base font-bold text-[#172443]">Información principal</h2>

            {{-- Nombre --}}
            <div>
                <label for="nombre" class="block text-sm font-bold text-[#172443]">
                    Nombre de la categoría <span class="text-red-500">*</span>
                </label>
                <p class="mt-0.5 text-xs text-slate-500">Título que verán los clientes en la página web.</p>
                <input type="text" id="nombre" name="nombre" 
                       value="{{ old('nombre', $categoria->nombre ?? '') }}" required
                       placeholder="Ej: Tanques y reservorios"
                       class="mt-2 w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#243c78] focus:outline-none focus:ring-1 focus:ring-[#243c78]">
                @error('nombre')
                    <p class="mt-1.5 text-xs font-semibold text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Descripción --}}
            <div class="mt-5">
                <label for="descripcion" class="block text-sm font-bold text-[#172443]">
                    Descripción <span class="text-xs font-normal text-slate-400">(opcional)</span>
                </label>
                <p class="mt-0.5 text-xs text-slate-500">Breve resumen de los productos o soluciones de esta categoría.</p>
                <textarea id="descripcion" name="descripcion" rows="4"
                          placeholder="Ej: Fabricados a la medida para almacenamiento de agua y proyectos acuícolas..."
                          class="mt-2 w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#243c78] focus:outline-none focus:ring-1 focus:ring-[#243c78]">{{ old('descripcion', $categoria->descripcion ?? '') }}</textarea>
                @error('descripcion')
                    <p class="mt-1.5 text-xs font-semibold text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Foto de portada --}}
        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm sm:p-7">
            <h2 class="text-base font-bold text-[#172443]">Foto de la categoría</h2>
            <p class="mt-0.5 text-xs text-slate-500">Se muestra en la portada del catálogo. Formatos: JPG, PNG o WEBP (máx. 4 MB).</p>

            @if (!empty($categoria->imagen))
                <div class="mt-4 flex items-center gap-4 rounded-md border border-slate-200 bg-slate-50 p-3">
                    <img src="{{ asset('images/' . $categoria->imagen) }}" 
                         alt="Foto actual" 
                         class="h-20 w-32 rounded-md border border-slate-300 object-cover shadow-sm">
                    <div>
                        <span class="inline-block rounded bg-emerald-100 px-2 py-0.5 text-[0.7rem] font-bold text-emerald-800">
                            Foto actual activa
                        </span>
                        <p class="mt-1 text-xs text-slate-600">Para reemplazarla, selecciona un archivo nuevo abajo.</p>
                    </div>
                </div>
            @endif

            <input type="file" id="imagen" name="imagen" accept="image/*"
                   class="mt-4 block w-full text-sm text-slate-600 file:mr-4 file:rounded-md file:border-0 file:bg-[#243c78] file:px-4 file:py-2.5 file:text-xs file:font-bold file:text-white hover:file:bg-[#1b2d5c]">
            @error('imagen')
                <p class="mt-1.5 text-xs font-semibold text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- COLUMNA DERECHA: Panel de Publicación y Atajos --}}
    <div class="space-y-6">

        {{-- Tarjeta 1: Publicación --}}
        <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <h3 class="border-b border-slate-100 pb-3 text-sm font-bold text-[#172443]">Publicación</h3>

            {{-- Estado Activo/Inactivo --}}
            <div class="mt-4">
                <label class="flex cursor-pointer items-start gap-3 rounded-md border border-slate-200 bg-slate-50 p-3 hover:bg-slate-100">
                    <input type="checkbox" name="activo" value="1" 
                           class="mt-0.5 h-4 w-4 rounded border-slate-300 text-[#243c78] focus:ring-[#243c78]"
                           @checked(old('activo', $categoria->activo ?? true))>
                    <div>
                        <span class="block text-sm font-bold text-[#172443]">Visible en la web</span>
                        <span class="block text-xs text-slate-500">Los clientes podrán entrar y ver sus productos</span>
                    </div>
                </label>
            </div>

            {{-- Orden --}}
            <div class="mt-4">
                <label for="orden" class="block text-xs font-bold text-[#172443]">Orden de aparición</label>
                <p class="mt-0.5 text-[0.7rem] text-slate-500">0 aparece primero en el menú</p>
                <input type="number" id="orden" name="orden" 
                       value="{{ old('orden', $categoria->orden ?? 0) }}" min="0"
                       class="mt-1.5 w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-[#243c78] focus:outline-none">
            </div>

            {{-- Botones de acción principales --}}
            <div class="mt-6 space-y-2 border-t border-slate-100 pt-4">
                <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-md bg-[#243c78] px-4 py-2.5 text-sm font-bold text-white shadow-sm transition-colors hover:bg-[#1b2d5c]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    {{ !empty($categoria) ? 'Guardar cambios' : 'Crear categoría' }}
                </button>

                <a href="{{ route('admin.categorias.index') }}"
                   class="block w-full rounded-md border border-slate-300 bg-white py-2 text-center text-xs font-semibold text-slate-600 transition-colors hover:bg-slate-50">
                    Cancelar
                </a>
            </div>
        </div>

        {{-- Tarjeta 2: Atajos y métricas (Solo aparece al Editar) --}}
        @if (!empty($categoria->slug))
            <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="border-b border-slate-100 pb-3 text-sm font-bold text-[#172443]">Vista pública y datos</h3>

                <div class="mt-3 space-y-3">
                    <a href="{{ route('catalogo.show', $categoria->slug) }}" target="_blank"
                       class="inline-flex w-full items-center justify-center gap-2 rounded-md border border-[#243c78]/25 bg-blue-50/50 px-3 py-2 text-xs font-bold text-[#243c78] hover:bg-blue-100/70">
                        Ver en el sitio web ↗
                    </a>

                    <div class="rounded-md bg-slate-50 p-3 text-xs text-slate-600 space-y-1">
                        <p><span class="font-semibold text-slate-700">Productos:</span> {{ $categoria->productos()->count() }} asociados</p>
                        <p><span class="font-semibold text-slate-700">Creada:</span> {{ $categoria->created_at?->format('d/m/Y') }}</p>
                    </div>
                </div>
            </div>
        @endif

        {{-- Tarjeta 3: Consejos útiles --}}
        <div class="rounded-lg border border-blue-100 bg-blue-50/60 p-4 text-xs text-slate-600">
            <p class="font-bold text-[#243c78] mb-1">💡 Consejo práctico</p>
            <p class="leading-relaxed">Usa fotos horizontales y con buena iluminación. Una vez guardes la categoría, podrás asociarle productos desde la sección de Productos.</p>
        </div>

    </div>

</div>