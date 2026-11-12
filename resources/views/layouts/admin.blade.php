<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel administrativo | Acuicompani S.A.S')</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-[#f6f8fa] text-[#172443]">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-[1240px] items-center justify-between px-5 py-4 sm:px-8">
            <span class="text-sm font-bold">Acuicompani · Panel administrativo</span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-sm font-semibold text-slate-500 transition-colors hover:text-[#e5322d]">
                    Cerrar sesión
                </button>
            </form>
        </div>
    </header>

    <main class="mx-auto max-w-[1240px] px-5 py-10 sm:px-8">
        @yield('content')
    </main>
</body>
</html>