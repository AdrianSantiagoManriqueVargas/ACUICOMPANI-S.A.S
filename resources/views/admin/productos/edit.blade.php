@extends('layouts.admin')

@section('title', 'Editar producto | Panel administrativo')

@section('content')
    <div class="mb-6 flex items-center gap-4">
        <a href="{{ route('admin.productos.index') }}" 
           class="inline-flex items-center gap-2 rounded-md border border-slate-300 bg-white px-3.5 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Volver a productos
        </a>
        <div>
            <h1 class="text-2xl font-bold text-[#172443]">Editar producto</h1>
            <p class="text-xs text-slate-500">Modificando: {{ $producto->nombre }}</p>
        </div>
    </div>
    
    {{-- Formulario principal del producto --}}
    <form method="POST" action="{{ route('admin.productos.update', $producto) }}" enctype="multipart/form-data">
        @method('PUT')
        @include('admin.productos._form')
    </form>

    {{-- Bloque de Medidas en tarjeta destacada --}}
    <div class="mt-10 rounded-lg border border-slate-200 bg-white p-6 shadow-sm sm:p-7">
        <div class="border-b border-slate-100 pb-4">
            <h2 class="text-lg font-bold text-[#172443]">Medidas y capacidades</h2>
            <p class="mt-0.5 text-xs text-slate-500">Configura los diámetros y capacidades disponibles que verán los clientes en la tabla técnica.</p>
        </div>

        {{-- Tabla de medidas existentes --}}
        <div class="mt-5 overflow-x-auto rounded-md border border-slate-200">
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
                            {{-- Formulario de actualización en línea --}}
                            <td class="px-3 py-2">
                                <form id="form-update-medida-{{ $medida->id }}" method="POST"
                                      action="{{ route('admin.medidas.update', [$producto, $medida]) }}">
                                    @csrf
                                    @method('PUT')
                                </form>
                                <input form="form-update-medida-{{ $medida->id }}" type="number" step="0.01" name="diametro"
                                       value="{{ $medida->diametro }}" required
                                       class="w-28 rounded-md border border-slate-300 px-2.5 py-1.5 text-sm focus:border-[#243c78] focus:outline-none">
                            </td>
                            <td class="px-3 py-2">
                                <input form="form-update-medida-{{ $medida->id }}" type="number" step="0.01" name="capacidad"
                                       value="{{ $medida->capacidad }}" required
                                       class="w-32 rounded-md border border-slate-300 px-2.5 py-1.5 text-sm focus:border-[#243c78] focus:outline-none">
                            </td>
                            <td class="px-3 py-2">
                                <input form="form-update-medida-{{ $medida->id }}" type="number" name="orden"
                                       value="{{ $medida->orden }}"
                                       class="w-20 rounded-md border border-slate-300 px-2.5 py-1.5 text-sm focus:border-[#243c78] focus:outline-none">
                            </td>
                            <td class="px-3 py-2 text-right">
                                <div class="flex items-center justify-end gap-3">
                                    <button form="form-update-medida-{{ $medida->id }}" type="submit"
                                            class="rounded border border-[#243c78]/30 bg-white px-2.5 py-1 text-xs font-semibold text-[#243c78] hover:bg-slate-50">
                                        Guardar
                                    </button>

                                    <form method="POST" action="{{ route('admin.medidas.destroy', [$producto, $medida]) }}"
                                          onsubmit="return confirm('¿Eliminar la medida de {{ $medida->diametro }}m?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded border border-red-200 bg-white px-2.5 py-1 text-xs font-semibold text-red-600 hover:bg-red-50">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-sm text-slate-500">
                                Este producto todavía no tiene medidas registradas. Agrega la primera abajo.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Formulario para agregar nueva medida --}}
        <div class="mt-6 rounded-md border border-dashed border-slate-300 bg-slate-50 p-4">
            <h3 class="text-xs font-bold text-[#172443] mb-3">+ Agregar nueva medida</h3>
            <form method="POST" action="{{ route('admin.medidas.store', $producto) }}"
                  class="flex flex-wrap items-end gap-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Diámetro (m)</label>
                    <input type="number" step="0.01" name="diametro" required placeholder="Ej: 3.50"
                           class="mt-1 w-28 rounded-md border border-slate-300 bg-white px-2.5 py-1.5 text-sm focus:border-[#243c78] focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Capacidad (L)</label>
                    <input type="number" step="0.01" name="capacidad" required placeholder="Ej: 10000"
                           class="mt-1 w-32 rounded-md border border-slate-300 bg-white px-2.5 py-1.5 text-sm focus:border-[#243c78] focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Orden</label>
                    <input type="number" name="orden" value="0"
                           class="mt-1 w-20 rounded-md border border-slate-300 bg-white px-2.5 py-1.5 text-sm focus:border-[#243c78] focus:outline-none">
                </div>
                <button type="submit" 
                        class="rounded-md bg-[#243c78] px-4 py-2 text-xs font-bold text-white transition-colors hover:bg-[#1b2d5c]">
                    Agregar medida
                </button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/admin-productos.js') }}"></script>
@endpush