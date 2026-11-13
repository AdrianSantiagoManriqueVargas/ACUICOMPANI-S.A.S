@extends('layouts.admin')

@section('title', 'Editar producto | Panel administrativo')

@section('content')
    <h1 class="text-2xl font-bold">Editar producto</h1>

    <form method="POST" action="{{ route('admin.productos.update', $producto) }}" enctype="multipart/form-data" class="mt-6 max-w-xl">
        @method('PUT')
        @include('admin.productos._form')
    </form>

    {{-- Medidas --}}
    <div class="mt-12 max-w-3xl">
        <h2 class="text-lg font-bold text-[#172443]">Medidas</h2>
        <p class="mt-1 text-sm text-slate-500">Diámetro y capacidad de cada tamaño disponible para este producto.</p>

        <div class="mt-4 overflow-x-auto rounded-md border border-slate-200 bg-white">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#243c78] text-white">
                    <tr>
                        <th class="px-4 py-2.5 font-semibold">Diámetro (m)</th>
                        <th class="px-4 py-2.5 font-semibold">Capacidad (L)</th>
                        <th class="px-4 py-2.5 font-semibold">Orden</th>
                        <th class="px-4 py-2.5 text-right font-semibold">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($producto->medidas as $medida)
                        <tr class="odd:bg-[#f6f8fa]">
                            {{-- Formulario invisible de actualización mediante ID --}}
                            <td class="px-3 py-2">
                                <form id="form-update-medida-{{ $medida->id }}" method="POST"
                                      action="{{ route('admin.medidas.update', [$producto, $medida]) }}">
                                    @csrf
                                    @method('PUT')
                                </form>
                                <input form="form-update-medida-{{ $medida->id }}" type="number" step="0.01" name="diametro"
                                       value="{{ $medida->diametro }}" required
                                       class="w-24 rounded-md border border-slate-300 px-2 py-1.5 text-sm">
                            </td>
                            <td class="px-3 py-2">
                                <input form="form-update-medida-{{ $medida->id }}" type="number" step="0.01" name="capacidad"
                                       value="{{ $medida->capacidad }}" required
                                       class="w-28 rounded-md border border-slate-300 px-2 py-1.5 text-sm">
                            </td>
                            <td class="px-3 py-2">
                                <input form="form-update-medida-{{ $medida->id }}" type="number" name="orden"
                                       value="{{ $medida->orden }}"
                                       class="w-16 rounded-md border border-slate-300 px-2 py-1.5 text-sm">
                            </td>
                            <td class="px-3 py-2 text-right">
                                <div class="flex items-center justify-end gap-3">
                                    <button form="form-update-medida-{{ $medida->id }}" type="submit"
                                            class="text-xs font-semibold text-[#243c78] hover:underline">
                                        Guardar
                                    </button>

                                    {{-- Formulario directo para eliminar en la misma fila --}}
                                    <form method="POST" action="{{ route('admin.medidas.destroy', [$producto, $medida]) }}"
                                          onsubmit="return confirm('¿Eliminar la medida de {{ $medida->diametro }}m?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-red-600 hover:underline">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-slate-500">Este producto todavía no tiene medidas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Agregar medida --}}
        <form method="POST" action="{{ route('admin.medidas.store', $producto) }}"
              class="mt-6 flex flex-wrap items-end gap-3 rounded-md border border-dashed border-slate-300 p-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-[#172443]">Diámetro (m)</label>
                <input type="number" step="0.01" name="diametro" required class="mt-1 w-28 rounded-md border border-slate-300 px-2 py-1.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#172443]">Capacidad (L)</label>
                <input type="number" step="0.01" name="capacidad" required class="mt-1 w-32 rounded-md border border-slate-300 px-2 py-1.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#172443]">Orden</label>
                <input type="number" name="orden" class="mt-1 w-20 rounded-md border border-slate-300 px-2 py-1.5 text-sm">
            </div>
            <button type="submit" class="rounded-md bg-[#243c78] px-4 py-2 text-sm font-bold text-white transition-colors hover:bg-[#1b2d5c]">
                Agregar medida
            </button>
        </form>
    </div>
@endsection