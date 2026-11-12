@extends('layouts.guest')

@section('title', 'Iniciar sesion | Acuicompani S.A.S')

@section('content')
    <div class="rounded-lg border border-slate-200 bg-white p-8 shadow-[0_12px_36px_rgba(27,48,91,.08)]">
        <h1 class="text-xl font-bold text-[#172443]">Panel administrativo</h1>
        <p class="mt-1 text-sm text-slate-500">Acuicompani S.A.S</p>

        @if ($errors->any())
            <div class="mt-5 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="mt-6 flex flex-col gap-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-semibold text-[#172443]">Correo</label>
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
                Recordarme
            </label>

            <button type="submit"
                    class="mt-2 rounded-md bg-[#243c78] px-4 py-2.5 text-sm font-bold text-white transition-colors hover:bg-[#1b2d5c] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#243c78]">
                Iniciar sesión
            </button>
        </form>
    </div>
@endsection