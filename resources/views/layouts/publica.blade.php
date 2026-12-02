<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WildCamp — Loja de Equipamento de Aventura e Sobrevivência</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-100 text-stone-900 antialiased min-h-screen flex flex-col">
    <div class="bg-emerald-950 text-emerald-100 text-xs py-1.5 px-4 text-center border-b border-emerald-900">
        Equipamento, vestuário e acessórios testados para campismo selvagem e expedição.
    </div>

    <header class="sticky top-0 z-30 bg-stone-950/95 backdrop-blur text-white border-b border-stone-800">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-bold text-lg tracking-tight text-white">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-amber-600 text-white text-sm font-extrabold shadow-sm">
                        W
                    </span>
                    <span>Wild<span class="text-amber-400">Camp</span></span>
                </a>

                <nav class="hidden sm:flex items-center gap-6 text-sm text-stone-300">
                    <a href="{{ route('home') }}" class="hover:text-white transition-colors {{ request()->routeIs('home') ? 'text-white font-medium' : '' }}">
                        Loja
                    </a>
                    <a href="{{ route('contacto') }}" class="hover:text-white transition-colors {{ request()->routeIs('contacto') ? 'text-white font-medium' : '' }}">
                        Contacto
                    </a>
                </nav>
            </div>

            <div class="flex items-center gap-2.5 text-sm">
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.equipamentos.index') }}" class="px-3.5 py-1.5 rounded-lg bg-amber-600 hover:bg-amber-500 text-white font-medium transition-colors">
                            Gestão Loja
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="px-3.5 py-1.5 rounded-lg bg-stone-800 hover:bg-stone-700 text-stone-100 font-medium transition-colors">
                            A minha conta
                        </a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-lg border border-stone-700 text-stone-300 hover:text-white hover:border-stone-500 transition-colors">
                            Sair
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-3.5 py-1.5 rounded-lg text-stone-300 hover:text-white transition-colors">
                        Entrar
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-1.5 rounded-lg bg-amber-600 hover:bg-amber-500 text-white font-medium transition-colors">
                        Criar conta
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="max-w-6xl w-full mx-auto px-4 sm:px-6 py-8 flex-1">
        @if (session('sucesso'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('sucesso') }}
            </div>
        @endif

        @yield('conteudo')
    </main>

    <footer class="bg-stone-950 text-stone-400 text-sm border-t border-stone-800 mt-16">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
                <p class="font-semibold text-white">Wild<span class="text-amber-400">Camp</span></p>
                <p class="text-xs text-stone-500 mt-0.5">Equipamento, vestuário e acessórios para campismo selvagem e outdoor.</p>
            </div>
            <div class="flex items-center gap-6 text-xs sm:text-sm">
                <a href="{{ route('home') }}" class="hover:text-white transition-colors">Catálogo</a>
                <a href="{{ route('contacto') }}" class="hover:text-white transition-colors">Apoio ao Cliente</a>
            </div>
        </div>
    </footer>
</body>
</html>
