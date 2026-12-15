
@csrf

<div class="grid gap-6 lg:grid-cols-[1fr_340px]">

    {{-- COLUMNA IZQUIERDA --}}
    <div class="space-y-6">
        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm sm:p-7">
            <h2 class="mb-4 text-base font-bold text-[#172443]">Información principal</h2>

            {{-- Categoría principal --}}
            <div>
                <label for="categoria_id" class="block text-sm font-bold text-[#172443]">
                    Categoría principal <span class="text-red-500">*</span>
                </label>
                <p class="mt-0.5 text-xs text-slate-500">
                    Selecciona la categoría a la que pertenecerá esta subcategoría.
                </p>

                <select id="categoria_id" name="categoria_id" required
                        class="mt-2 w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#243c78] focus:outline-none focus:ring-1 focus:ring-[#243c78]">
                    <option value="">Selecciona una categoría</option>

                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria->id }}"
                            @selected(old('categoria_id', $subcategoria->categoria_id ?? '') == $categoria->id)>
                            {{ $categoria->nombre }}
                        </option>
                    @endforeach
                </select>

                @error('categoria_id')
                    <p class="mt-1.5 text-xs font-semibold text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Nombre --}}
            <div class="mt-5">
                <label for="nombre" class="block text-sm font-bold text-[#172443]">
                    Nombre de la subcategoría <span class="text-red-500">*</span>
                </label>
                <p class="mt-0.5 text-xs text-slate-500">
                    Nombre que identificará este grupo de productos.
                </p>

                <input type="text" id="nombre" name="nombre"
                       value="{{ old('nombre', $subcategoria->nombre ?? '') }}"
                       required
                       placeholder="Ej: Luminaria Solar"
                       class="mt-2 w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#243c78] focus:outline-none focus:ring-1 focus:ring-[#243c78]">

                @error('nombre')
                    <p class="mt-1.5 text-xs font-semibold text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    {{-- COLUMNA DERECHA --}}
    <div class="space-y-6">

        <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <h3 class="border-b border-slate-100 pb-3 text-sm font-bold text-[#172443]">
                Publicación
            </h3>

            {{-- Estado --}}
            <div class="mt-4">
                <label class="flex cursor-pointer items-start gap-3 rounded-md border border-slate-200 bg-slate-50 p-3 hover:bg-slate-100">
                    <input type="checkbox" name="activo" value="1"
                           class="mt-0.5 h-4 w-4 rounded border-slate-300 text-[#243c78] focus:ring-[#243c78]"
                           @checked(old('activo', $subcategoria->activo ?? true))>

                    <div>
                        <span class="block text-sm font-bold text-[#172443]">Visible en la web</span>
                        <span class="block text-xs text-slate-500">
                            La subcategoría estará disponible en el catálogo.
                        </span>
                    </div>
                </label>
            </div>

            {{-- Orden --}}
            <div class="mt-4">
                <label for="orden" class="block text-xs font-bold text-[#172443]">
                    Orden de aparición
                </label>
                <p class="mt-0.5 text-[0.7rem] text-slate-500">
                    0 aparece primero.
                </p>

                <input type="number" id="orden" name="orden"
                       value="{{ old('orden', $subcategoria->orden ?? 0) }}"
                       min="0"
                       class="mt-1.5 w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-[#243c78] focus:outline-none">

                @error('orden')
                    <p class="mt-1.5 text-xs font-semibold text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Acciones --}}
            <div class="mt-6 space-y-2 border-t border-slate-100 pt-4">
                <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-md bg-[#243c78] px-4 py-2.5 text-sm font-bold text-white shadow-sm transition-colors hover:bg-[#1b2d5c]">
                    {{ !empty($subcategoria) ? 'Guardar cambios' : 'Crear subcategoría' }}
                </button>

                <a href="{{ route('admin.subcategorias.index') }}"
                   class="block w-full rounded-md border border-slate-300 bg-white py-2 text-center text-xs font-semibold text-slate-600 transition-colors hover:bg-slate-50">
                    Cancelar
                </a>
            </div>
        </div>

    </div>
</div>
