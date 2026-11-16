@extends('layouts.guest')

@section('title', 'Iniciar sesión | Acuicompani S.A.S')

@section('content')
    <div class="rounded-lg border border-slate-200 bg-white p-8 shadow-[0_12px_36px_rgba(27,48,91,.08)]">
        <h1 class="text-xl font-bold text-[#172443]">Panel administrativo</h1>
        <p class="mt-1 text-sm text-slate-500">Acuicompani S.A.S</p>

        {{-- Aviso claro sobre el tipo de acceso --}}
        <div class="mt-4 rounded-md border border-amber-200 bg-amber-50/80 p-3.5 text-xs text-amber-900">
            <p class="font-bold flex items-center gap-1.5">
                <svg class="h-4 w-4 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                Acceso exclusivo para administradores
            </p>
            <p class="mt-1 text-amber-800/90 leading-relaxed">
                Este acceso es solo para personal autorizado de la empresa. Este sitio web no cuenta con registro público de usuarios.
            </p>
        </div>

        @if ($errors->any())
            <div class="mt-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="mt-5 flex flex-col gap-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-semibold text-[#172443]">Correo corporativo</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                       class="mt-1.5 w-full rounded-md border border-slate-300 px-3 py-2.5 text-sm focus:border-[#243c78] focus:outline-none focus:ring-1 focus:ring-[#243c78]">
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-[#172443]">Contraseña</label>
                <input type="password" id="password" name="password" required
                       class="mt-1.5 w-full rounded-md border border-slate-300 px-3 py-2.5 text-sm focus:border-[#243c78] focus:outline-none focus:ring-1 focus:ring-[#243c78]">
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="recordar" class="rounded border-slate-300">
                Recordarme en este equipo
            </label>

            <button type="submit"
                    class="mt-2 rounded-md bg-[#243c78] px-4 py-2.5 text-sm font-bold text-white transition-colors hover:bg-[#1b2d5c] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#243c78]">
                Iniciar sesión
            </button>
        </form>

        {{-- Enlace para volver a la página web --}}
        <div class="mt-6 border-t border-slate-100 pt-4 text-center">
            <a href="{{ url('/') }}" class="text-xs font-semibold text-slate-500 hover:text-[#243c78]">
                ← Volver al sitio web principal
            </a>
        </div>
    </div>
@endsection