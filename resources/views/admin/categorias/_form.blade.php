@csrf

<div class="flex flex-col gap-5">
    <div>
        <label for="nombre" class="block text-sm font-semibold text-[#172443]">Nombre</label>
        <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $categoria->nombre ?? '') }}" required
               class="mt-1.5 w-full rounded-md border border-slate-300 px-3 py-2.5 text-sm focus:border-[#243c78] focus:outline-none focus:ring-1 focus:ring-[#243c78]">
        @error('nombre')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="descripcion" class="block text-sm font-semibold text-[#172443]">Descripción</label>
        <textarea id="descripcion" name="descripcion" rows="3"
                  class="mt-1.5 w-full rounded-md border border-slate-300 px-3 py-2.5 text-sm focus:border-[#243c78] focus:outline-none focus:ring-1 focus:ring-[#243c78]">{{ old('descripcion', $categoria->descripcion ?? '') }}</textarea>
    </div>

    <div>
        <label for="imagen" class="block text-sm font-semibold text-[#172443]">Imagen</label>

        @if (!empty($categoria->imagen))
            <img src="{{ asset('images/' . $categoria->imagen) }}" alt="" class="mt-2 h-32 w-32 rounded-md border border-slate-200 object-cover">
            <p class="mt-1 text-xs text-slate-500">Si subes una nueva, reemplaza a esta.</p>
        @endif

        <input type="file" id="imagen" name="imagen" accept="image/*"
            class="mt-2 block w-full text-sm text-slate-600 file:mr-3 file:rounded-md file:border-0 file:bg-[#243c78] file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-[#1b2d5c]">
        @error('imagen')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>
    
    <div>
        <label for="orden" class="block text-sm font-semibold text-[#172443]">Orden</label>
        <input type="number" id="orden" name="orden" value="{{ old('orden', $categoria->orden ?? 0) }}" min="0"
               class="mt-1.5 w-32 rounded-md border border-slate-300 px-3 py-2.5 text-sm focus:border-[#243c78] focus:outline-none focus:ring-1 focus:ring-[#243c78]">
    </div>

    <label class="flex items-center gap-2 text-sm text-slate-700">
        <input type="checkbox" name="activo" value="1" class="rounded border-slate-300"
               @checked(old('activo', $categoria->activo ?? true))>
        Categoría activa (visible en el catálogo)
    </label>

    <div class="flex gap-3">
        <button type="submit"
                class="rounded-md bg-[#243c78] px-5 py-2.5 text-sm font-bold text-white transition-colors hover:bg-[#1b2d5c]">
            Guardar
        </button>
        <a href="{{ route('admin.categorias.index') }}"
           class="rounded-md border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-600 transition-colors hover:bg-slate-50">
            Cancelar
        </a>
    </div>
</div>