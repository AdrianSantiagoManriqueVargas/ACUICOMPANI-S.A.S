@extends('layouts.admin')

@section('title', 'Mi Perfil y Seguridad | Panel administrativo')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-[#172443]">Mi Perfil y Seguridad</h1>
            <p class="text-xs text-slate-500">Administra los datos de acceso a tu cuenta y cambia tu contraseña.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" 
           class="inline-flex items-center gap-2 rounded-md border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
            ← Volver al Dashboard
        </a>
    </div>

    @if (session('mensaje'))
        <div class="mb-6 rounded-md border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-800">
            ✓ {{ session('mensaje') }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.perfil.update') }}" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Bloque 1: Datos Personales --}}
        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm sm:p-7">
            <h2 class="text-base font-bold text-[#172443]">Datos del Administrador</h2>
            <p class="mt-0.5 text-xs text-slate-500">Nombre visible en el panel y correo para iniciar sesión.</p>

            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="name" class="block text-xs font-bold text-slate-700">Nombre completo <span class="text-red-500">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $usuario->name) }}" required
                           class="mt-1.5 w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#243c78] focus:outline-none focus:ring-1 focus:ring-[#243c78]">
                    @error('name')
                        <p class="mt-1 text-xs text-red-600 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-xs font-bold text-slate-700">Correo electrónico <span class="text-red-500">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email', $usuario->email) }}" required
                           class="mt-1.5 w-full rounded-md border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#243c78] focus:outline-none focus:ring-1 focus:ring-[#243c78]">
                    @error('email')
                        <p class="mt-1 text-xs text-red-600 font-semibold">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Bloque 2: Cambio de Contraseña --}}
        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm sm:p-7">
            <h2 class="text-base font-bold text-[#172443]">Cambiar Contraseña</h2>
            <p class="mt-0.5 text-xs text-slate-500">Deja estos campos en blanco si solo quieres actualizar tu nombre o correo.</p>

            <div class="mt-5 max-w-xl space-y-4">
                <div>
                    <label for="current_password" class="block text-xs font-bold text-slate-700">Contraseña actual</label>
                    <p class="text-[0.7rem] text-slate-400">Requerida únicamente si vas a establecer una nueva contraseña.</p>
                    <input type="password" id="current_password" name="current_password" autocomplete="current-password"
                           placeholder="Tu contraseña actual"
                           class="mt-1.5 w-full rounded-md border border-slate-300 px-3.5 py-2 text-sm focus:border-[#243c78] focus:outline-none focus:ring-1 focus:ring-[#243c78]">
                    @error('current_password')
                        <p class="mt-1 text-xs text-red-600 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="password" class="block text-xs font-bold text-slate-700">Nueva contraseña</label>
                        <input type="password" id="password" name="password" autocomplete="new-password"
                               placeholder="Mínimo 6 caracteres"
                               class="mt-1.5 w-full rounded-md border border-slate-300 px-3.5 py-2 text-sm focus:border-[#243c78] focus:outline-none focus:ring-1 focus:ring-[#243c78]">
                        @error('password')
                            <p class="mt-1 text-xs text-red-600 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold text-slate-700">Confirmar nueva contraseña</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password"
                               placeholder="Repite la nueva contraseña"
                               class="mt-1.5 w-full rounded-md border border-slate-300 px-3.5 py-2 text-sm focus:border-[#243c78] focus:outline-none focus:ring-1 focus:ring-[#243c78]">
                    </div>
                </div>
            </div>
        </div>

        {{-- Botón de Guardar --}}
        <div class="flex justify-end gap-3">
            <button type="submit" 
                    class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-md bg-[#243c78] px-6 py-2.5 text-sm font-bold text-white shadow-sm transition-colors hover:bg-[#1b2d5c]">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Guardar cambios de perfil
            </button>
        </div>
    </form>
@endsection