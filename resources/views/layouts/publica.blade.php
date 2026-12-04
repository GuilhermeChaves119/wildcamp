<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WildCamp — Loja de Equipamento de Aventura e Sobrevivência</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .wc-bg-layer {
            position: fixed;
            inset: 0;
            z-index: -2;
            overflow: hidden;
            pointer-events: none;
            background: linear-gradient(180deg, #cfe0d8 0%, #e4ebe4 48%, #d6dfd7 100%);
        }
        .wc-bg-mountains {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 62vh;
            min-height: 300px;
            filter: blur(2.5px);
            transform: scale(1.04);
            transform-origin: bottom center;
        }
        .wc-bg-overlay {
            position: fixed;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            background: linear-gradient(
                180deg,
                rgba(245, 245, 244, 0.36) 0%,
                rgba(245, 245, 244, 0.52) 55%,
                rgba(231, 229, 228, 0.62) 100%
            );
        }
        .wc-topbar-strip {
            background: #064e3b;
            color: #d1fae5;
            font-size: 12px;
            padding: 6px 16px;
            text-align: center;
            border-bottom: 1px solid #065f46;
        }
        .wc-header {
            position: sticky;
            top: 0;
            z-index: 30;
            background: rgba(12, 10, 9, 0.92);
            backdrop-filter: blur(12px);
            color: #ffffff;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.14);
        }
        .wc-header-inner {
            max-width: 1152px;
            margin: 0 auto;
            padding: 0 20px;
            min-height: 64px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .wc-brand-nav {
            display: flex;
            align-items: center;
            gap: 28px;
        }
        .wc-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 18px;
            color: #ffffff;
            text-decoration: none;
        }
        .wc-brand-badge {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: #d97706;
            color: #ffffff;
            font-size: 14px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .wc-nav-links {
            display: flex;
            align-items: center;
            gap: 20px;
            font-size: 14px;
            color: #d6d3d1;
        }
        .wc-nav-links a {
            color: inherit;
            text-decoration: none;
        }
        .wc-nav-links a:hover {
            color: #ffffff;
        }
        .wc-header-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }
        .wc-main {
            max-width: 1152px;
            width: 100%;
            margin: 0 auto;
            padding: 32px 20px;
            flex: 1;
        }
        .wc-flash-success {
            margin-bottom: 24px;
            border-radius: 12px;
            border: 1px solid #a7f3d0;
            background: rgba(236, 253, 245, 0.94);
            color: #065f46;
            padding: 12px 16px;
            font-size: 14px;
            backdrop-filter: blur(6px);
        }
        .wc-footer {
            background: rgba(12, 10, 9, 0.95);
            backdrop-filter: blur(10px);
            color: #a8a29e;
            font-size: 14px;
            border-top: 1px solid #292524;
            margin-top: 64px;
        }
        .wc-footer-inner {
            max-width: 1152px;
            margin: 0 auto;
            padding: 32px 20px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
    </style>
</head>
<body class="bg-stone-100 text-stone-900 antialiased min-h-screen flex flex-col relative">
    {{-- Fundo de montanhas desfocado em camadas --}}
    <div class="wc-bg-layer" aria-hidden="true">
        <svg class="wc-bg-mountains" viewBox="0 0 1440 600" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <polygon points="0,600 0,270 210,130 430,295 690,105 970,310 1210,165 1440,285 1440,600" fill="#52695d" fill-opacity="0.42" />
            <polygon points="0,600 0,340 280,195 540,360 830,175 1130,365 1440,225 1440,600" fill="#374c41" fill-opacity="0.54" />
            <polygon points="0,600 0,425 340,295 640,445 960,285 1260,435 1440,350 1440,600" fill="#22312a" fill-opacity="0.62" />
        </svg>
    </div>
    <div class="wc-bg-overlay" aria-hidden="true"></div>

    <div class="wc-topbar-strip bg-emerald-950 text-emerald-100 text-xs py-1.5 px-4 text-center border-b border-emerald-900">
        Equipamento, vestuário e acessórios testados para campismo selvagem e expedição.
    </div>

    <header class="wc-header sticky top-0 z-30 bg-stone-950/95 backdrop-blur text-white border-b border-stone-800">
        <div class="wc-header-inner max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <div class="wc-brand-nav flex items-center gap-8">
                <a href="{{ route('home') }}" class="wc-brand flex items-center gap-2.5 font-bold text-lg tracking-tight text-white">
                    <span class="wc-brand-badge inline-flex h-8 w-8 items-center justify-center rounded-lg bg-amber-600 text-white text-sm font-extrabold shadow-sm">
                        W
                    </span>
                    <span>Wild<span class="text-amber-400">Camp</span></span>
                </a>

                <nav class="wc-nav-links hidden sm:flex items-center gap-6 text-sm text-stone-300">
                    <a href="{{ route('home') }}" class="hover:text-white transition-colors {{ request()->routeIs('home') ? 'text-white font-medium' : '' }}">
                        Loja
                    </a>
                    <a href="{{ route('contacto') }}" class="hover:text-white transition-colors {{ request()->routeIs('contacto') ? 'text-white font-medium' : '' }}">
                        Contacto
                    </a>
                </nav>
            </div>

            <div class="wc-header-actions flex items-center gap-2.5 text-sm">
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.equipamentos.index') }}" class="px-3.5 py-1.5 rounded-lg bg-amber-600 hover:bg-amber-500 text-white font-medium transition-colors">
                            Gestão Loja
                        </a>
                    @else
                        <a href="{{ route('carrinho.index') }}" class="px-3 py-1.5 rounded-lg bg-stone-800 hover:bg-stone-700 text-stone-100 font-medium transition-colors">
                            Carrinho
                        </a>
                        <a href="{{ route('compras.index') }}" class="px-3 py-1.5 rounded-lg bg-stone-800 hover:bg-stone-700 text-stone-100 font-medium transition-colors">
                            Minhas Compras
                        </a>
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

    <main class="wc-main max-w-6xl w-full mx-auto px-4 sm:px-6 py-8 flex-1">
        @if (session('sucesso'))
            <div class="wc-flash-success mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('sucesso') }}
            </div>
        @endif

        @yield('conteudo')
    </main>

    <footer class="wc-footer bg-stone-950 text-stone-400 text-sm border-t border-stone-800 mt-16">
        <div class="wc-footer-inner max-w-6xl mx-auto px-4 sm:px-6 py-8 flex flex-col sm:flex-row items-center justify-between gap-4">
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
