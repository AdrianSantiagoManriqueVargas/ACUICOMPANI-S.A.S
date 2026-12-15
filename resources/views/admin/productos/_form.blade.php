@csrf

<div class="grid gap-6 lg:grid-cols-[1fr_340px]">

    {{-- COLUMNA IZQUIERDA: Datos del producto --}}
    <div class="space-y-6">
        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm sm:p-7">
            <h2 class="mb-4 text-base font-bold text-[#172443]">Información del producto</h2>

            {{-- Categoría --}}
            <div>
                <label for="categoria_id" class="block text-sm font-bold text-[#172443]">
                    Categoría a la que pertenece <span class="text-red-500">*</span>
                </label>
                <p class="mt-0.5 text-xs text-slate-500">Selecciona en qué sección del catálogo aparecerá.</p>
                <select id="categoria_id" name="categoria_id" required
                        class="mt-2 w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-[#243c78] focus:outline-none focus:ring-1 focus:ring-[#243c78]">
                    <option value="" disabled @selected(!old('categoria_id', $producto->categoria_id ?? null))>-- Selecciona una categoría --</option>
                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria->id }}" @selected(old('categoria_id', $producto->categoria_id ?? null) == $categoria->id)>
                            {{ $categoria->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('categoria_id')
                    <p class="mt-1.5 text-xs font-semibold text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Subcategoría --}}
            <div class="mt-5">
                <label for="subcategoria_id" class="block text-sm font-bold text-[#172443]">
                    Subcategoría <span class="text-xs font-normal text-slate-400">(opcional)</span>
                </label>
                <p class="mt-0.5 text-xs text-slate-500">
                    Si corresponde, selecciona una subcategoría de la categoría elegida.
                </p>

                <select id="subcategoria_id" name="subcategoria_id"
                        class="mt-2 w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-[#243c78] focus:outline-none focus:ring-1 focus:ring-[#243c78]">
                    <option value="">-- Sin subcategoría --</option>

                    @foreach ($categorias as $categoria)
                        @foreach ($categoria->subcategorias as $subcategoria)
                            <option value="{{ $subcategoria->id }}"
                                    data-categoria-id="{{ $categoria->id }}"
                                    @selected(old('subcategoria_id', $producto->subcategoria_id ?? null) == $subcategoria->id)>
                                {{ $subcategoria->nombre }}
                                {{ !$subcategoria->activo ? '(Inactiva)' : '' }}
                            </option>
                        @endforeach
                    @endforeach
                </select>

                @error('subcategoria_id')
                    <p class="mt-1.5 text-xs font-semibold text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Nombre --}}
            <div class="mt-5">
                <label for="nombre" class="block text-sm font-bold text-[#172443]">
                    Nombre del producto <span class="text-red-500">*</span>
                </label>
                <p class="mt-0.5 text-xs text-slate-500">Ej: Tanque de 2 anillos, Aireador Splash, etc.</p>
                <input type="text" id="nombre" name="nombre" 
                       value="{{ old('nombre', $producto->nombre ?? '') }}" required
                       placeholder="Ej: Tanque tipo australiano de 2 anillos"
                       class="mt-2 w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#243c78] focus:outline-none focus:ring-1 focus:ring-[#243c78]">
                @error('nombre')
                    <p class="mt-1.5 text-xs font-semibold text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Descripción --}}
            <div class="mt-5">
                <label for="descripcion" class="block text-sm font-bold text-[#172443]">
                    Descripción técnica o comercial <span class="text-xs font-normal text-slate-400">(opcional)</span>
                </label>
                <p class="mt-0.5 text-xs text-slate-500">Detalles sobre materiales, usos y recomendaciones de instalación.</p>
                <textarea id="descripcion" name="descripcion" rows="4"
                          placeholder="Ej: Fabricado en lámina galvanizada con recubrimiento de geomembrana HDPE de 1.0 mm..."
                          class="mt-2 w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#243c78] focus:outline-none focus:ring-1 focus:ring-[#243c78]">{{ old('descripcion', $producto->descripcion ?? '') }}</textarea>
                @error('descripcion')
                    <p class="mt-1.5 text-xs font-semibold text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Foto del producto --}}
        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm sm:p-7">
            <h2 class="text-base font-bold text-[#172443]">Foto del producto</h2>
            <p class="mt-0.5 text-xs text-slate-500">Imagen principal de la ficha técnica. Formatos: JPG, PNG o WEBP (máx. 4 MB).</p>

            @if (!empty($producto->imagen))
                <div class="mt-4 flex items-center gap-4 rounded-md border border-slate-200 bg-slate-50 p-3">
                    <img src="{{ asset('images/' . $producto->imagen) }}" 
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

    {{-- COLUMNA DERECHA: Publicación y Resumen --}}
    <div class="space-y-6">

        {{-- Tarjeta 1: Publicación --}}
        <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <h3 class="border-b border-slate-100 pb-3 text-sm font-bold text-[#172443]">Publicación</h3>

            {{-- Estado Activo/Inactivo --}}
            <div class="mt-4">
                <label class="flex cursor-pointer items-start gap-3 rounded-md border border-slate-200 bg-slate-50 p-3 hover:bg-slate-100">
                    <input type="checkbox" name="activo" value="1" 
                           class="mt-0.5 h-4 w-4 rounded border-slate-300 text-[#243c78] focus:ring-[#243c78]"
                           @checked(old('activo', $producto->activo ?? true))>
                    <div>
                        <span class="block text-sm font-bold text-[#172443]">Producto activo</span>
                        <span class="block text-xs text-slate-500">Visible para clientes en la web</span>
                    </div>
                </label>
            </div>

            {{-- Orden --}}
            <div class="mt-4">
                <label for="orden" class="block text-xs font-bold text-[#172443]">Orden de aparición</label>
                <p class="mt-0.5 text-[0.7rem] text-slate-500">0 aparece primero en su categoría</p>
                <input type="number" id="orden" name="orden" 
                       value="{{ old('orden', $producto->orden ?? 0) }}" min="0"
                       class="mt-1.5 w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-[#243c78] focus:outline-none">
            </div>

            {{-- Botones de acción --}}
            <div class="mt-6 space-y-2 border-t border-slate-100 pt-4">
                <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-md bg-[#243c78] px-4 py-2.5 text-sm font-bold text-white shadow-sm transition-colors hover:bg-[#1b2d5c]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    {{ !empty($producto) ? 'Guardar cambios' : 'Crear producto' }}
                </button>

                <a href="{{ route('admin.productos.index') }}"
                   class="block w-full rounded-md border border-slate-300 bg-white py-2 text-center text-xs font-semibold text-slate-600 transition-colors hover:bg-slate-50">
                    Cancelar
                </a>
            </div>
        </div>

        {{-- Tarjeta 2: Enlace a la web (solo al editar) --}}
        @if (!empty($producto->slug) && !empty($producto->categoria))
            <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="border-b border-slate-100 pb-3 text-sm font-bold text-[#172443]">Vista pública y datos</h3>

                <div class="mt-3 space-y-3">
                    <a href="{{ route('catalogo.producto', [$producto->categoria->slug, $producto->slug]) }}" target="_blank"
                       class="inline-flex w-full items-center justify-center gap-2 rounded-md border border-[#243c78]/25 bg-blue-50/50 px-3 py-2 text-xs font-bold text-[#243c78] hover:bg-blue-100/70">
                        Ver en el catálogo ↗
                    </a>

                    <div class="rounded-md bg-slate-50 p-3 text-xs text-slate-600 space-y-1">
                        <p><span class="font-semibold text-slate-700">Categoría:</span> {{ $producto->categoria->nombre }}</p>
                        <p><span class="font-semibold text-slate-700">Medidas:</span> {{ $producto->medidas->count() }} configuradas</p>
                        <p><span class="font-semibold text-slate-700">Creado:</span> {{ $producto->created_at?->format('d/m/Y') }}</p>
                    </div>
                </div>
            </div>
        @endif

        {{-- Tarjeta 3: Consejo --}}
        <div class="rounded-lg border border-blue-100 bg-blue-50/60 p-4 text-xs text-slate-600">
            <p class="font-bold text-[#243c78] mb-1">💡 Medidas técnicas</p>
            <p class="leading-relaxed">Las medidas (diámetro y capacidad en litros) se agregan y editan en la tabla inferior una vez que el producto está creado.</p>
        </div>

    </div>

</div>