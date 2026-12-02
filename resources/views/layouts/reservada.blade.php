<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WildCamp — Administração</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-100 text-stone-900 min-h-screen">
    <nav class="bg-stone-900 text-white border-b border-stone-700">
        <div class="max-w-6xl mx-auto px-4 py-4 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-6">
                <a href="{{ url('/') }}" class="font-bold text-lg tracking-wide text-amber-400">
                    WildCamp
                </a>
                <a href="{{ route('admin.categorias.index') }}" class="hover:text-amber-300">
                    Categorias
                </a>
                <a href="{{ route('admin.equipamentos.index') }}" class="hover:text-amber-300">
                    Equipamentos
                </a>
            </div>

            <div class="flex items-center gap-4 text-sm">
                <span>{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded bg-stone-700 hover:bg-stone-600">
                        Terminar sessão
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-8">
        @if (session('sucesso'))
            <div class="mb-6 rounded border border-emerald-300 bg-emerald-50 px-4 py-3 text-emerald-800">
                {{ session('sucesso') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded border border-red-300 bg-red-50 px-4 py-3 text-red-800">
                <p class="font-semibold mb-1">Verifica os campos do formulário:</p>
                <ul class="list-disc list-inside text-sm space-y-1">
                    @foreach ($errors->all() as $erro)
                        <li>{{ $erro }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('conteudo')
    </main>
</body>
</html>
