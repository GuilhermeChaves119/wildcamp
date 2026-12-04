@extends('layouts.publica')

@section('conteudo')
    <style>
        .wc-show-top {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 24px;
        }
        .wc-show-card {
            background: #ffffff;
            border: 1px solid #e7e5e4;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        .wc-show-grid {
            display: grid;
            grid-template-columns: 1fr;
        }
        @media (min-width: 1024px) {
            .wc-show-grid {
                grid-template-columns: 1fr 1fr;
            }
        }
        .wc-show-media {
            background: #fafaf9;
            padding: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 1px solid #e7e5e4;
        }
        @media (min-width: 1024px) {
            .wc-show-media {
                border-bottom: 0;
                border-right: 1px solid #e7e5e4;
            }
        }
        .wc-show-frame {
            width: 100%;
            max-width: 380px;
            aspect-ratio: 4 / 3;
            background: #ffffff;
            border: 1px solid #e7e5e4;
            border-radius: 12px;
            padding: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .wc-show-frame img {
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
            border-radius: 8px;
        }
        .wc-show-body {
            padding: 28px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 24px;
        }
        .wc-show-badges {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }
        .wc-show-specs {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }
        .wc-show-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
        }
        .wc-rel-grid {
            display: grid;
            grid-template-columns: repeat(1, minmax(0, 1fr));
            gap: 20px;
        }
        @media (min-width: 640px) {
            .wc-rel-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        @media (min-width: 1024px) {
            .wc-rel-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }
        .wc-rel-thumb {
            width: 100%;
            height: 150px;
            background: #fafaf9;
            padding: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 1px solid #f5f5f4;
        }
        .wc-rel-thumb img {
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
        }
        .wc-destaque-box {
            margin-top: 40px;
            background: #1c1917;
            color: #ffffff;
            border: 1px solid #292524;
            border-radius: 16px;
            padding: 20px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .wc-destaque-thumb {
            width: 64px;
            height: 64px;
            background: #292524;
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            padding: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .wc-destaque-thumb img {
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
            border-radius: 8px;
        }
    </style>

    {{-- Navegação de volta --}}
    <div class="wc-show-top mb-6 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-medium text-stone-600 hover:text-stone-900 transition-colors">
            ← Voltar ao catálogo
        </a>

        @if ($equipamento->categoria)
            <a href="{{ route('categorias.show', $equipamento->categoria) }}" class="text-xs font-semibold px-3.5 py-1.5 rounded-full bg-amber-100/90 text-amber-900 border border-amber-200/80 hover:bg-amber-200 transition-colors">
                Categoria: {{ $equipamento->categoria->nome }}
            </a>
        @endif
    </div>

    {{-- Cartão principal do Equipamento --}}
    <section class="wc-show-card bg-white rounded-2xl border border-stone-200/90 overflow-hidden shadow-sm">
        <div class="wc-show-grid grid grid-cols-1 lg:grid-cols-12">
            {{-- Imagem em dimensões controladas e proporcionais --}}
            <div class="wc-show-media lg:col-span-6 bg-stone-50/90 flex items-center justify-center p-6 sm:p-8 border-b lg:border-b-0 lg:border-r border-stone-200/80">
                <div class="wc-show-frame w-full max-w-md aspect-[4/3] bg-white rounded-xl border border-stone-200/80 p-3 flex items-center justify-center overflow-hidden shadow-xs">
                    <img
                        src="{{ $equipamento->imagem_url }}"
                        alt="{{ $equipamento->nome }}"
                        class="max-w-full max-h-full w-auto h-auto object-contain rounded-lg"
                    >
                </div>
            </div>

            {{-- Informação e Compra --}}
            <div class="wc-show-body lg:col-span-6 p-6 sm:p-8 flex flex-col justify-between gap-6">
                <div class="space-y-4">
                    <div class="wc-show-badges flex flex-wrap items-center gap-2">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-stone-900 text-stone-100">
                            Nível: {{ $equipamento->nivel_sobrevivencia }}
                        </span>

                        @if ($equipamento->stock > 0)
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Em stock ({{ $equipamento->stock }} un.)
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-200">
                                Esgotado
                            </span>
                        @endif
                    </div>

                    <div>
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-stone-900 tracking-tight leading-snug">
                            {{ $equipamento->nome }}
                        </h1>

                        <p class="mt-2 text-3xl font-extrabold text-amber-600 tracking-tight">
                            {{ number_format($equipamento->preco, 2, ',', '.') }} €
                        </p>
                    </div>

                    <div class="pt-3 border-t border-stone-100">
                        <h2 class="text-[11px] font-bold uppercase tracking-wider text-stone-400 mb-1.5">Descrição</h2>
                        <p class="text-stone-600 text-sm leading-relaxed">
                            {{ $equipamento->descricao }}
                        </p>
                    </div>

                    {{-- Ficha técnica rápida --}}
                    <div class="wc-show-specs grid grid-cols-2 gap-3 pt-1">
                        <div class="p-3.5 rounded-xl bg-stone-50 border border-stone-200/70">
                            <span class="block text-[11px] font-semibold uppercase tracking-wide text-stone-400">Categoria</span>
                            <span class="mt-0.5 block text-sm font-bold text-stone-800 truncate">{{ $equipamento->categoria->nome ?? 'Sem categoria' }}</span>
                        </div>

                        <div class="p-3.5 rounded-xl bg-stone-50 border border-stone-200/70">
                            <span class="block text-[11px] font-semibold uppercase tracking-wide text-stone-400">Peso</span>
                            <span class="mt-0.5 block text-sm font-bold text-stone-800">
                                {{ $equipamento->peso_gramas ? $equipamento->peso_gramas . ' g' : 'Não especificado' }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Área de Compra (consoante perfil guest / user / admin) --}}
                <div class="pt-5 border-t border-stone-200/80">
                    @auth
                        @if (auth()->user()->isCliente())
                            @if ($equipamento->stock > 0)
                                <div class="space-y-4">
                                    <div>
                                        <label for="quantidade" class="block text-xs font-bold uppercase tracking-wider text-stone-500 mb-1.5">
                                            Quantidade
                                        </label>
                                        <input
                                            type="number"
                                            id="quantidade"
                                            name="quantidade"
                                            form="form-adicionar-carrinho"
                                            min="1"
                                            max="{{ $equipamento->stock }}"
                                            value="{{ old('quantidade', 1) }}"
                                            class="w-28 rounded-xl border-stone-300 text-sm font-semibold text-stone-900 focus:border-amber-500 focus:ring-amber-500"
                                        >
                                    </div>

                                    <div class="wc-show-actions flex flex-wrap items-center gap-3">
                                        <form id="form-adicionar-carrinho" method="POST" action="{{ route('carrinho.adicionar', $equipamento) }}">
                                            @csrf
                                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-stone-900 hover:bg-stone-800 text-white text-sm font-semibold shadow-xs transition-colors cursor-pointer">
                                                Adicionar ao carrinho
                                            </button>
                                        </form>

                                        <form id="form-comprar-agora" method="POST" action="{{ route('compras.store', $equipamento) }}">
                                            @csrf
                                            <input type="hidden" id="quantidade-comprar" name="quantidade" value="{{ old('quantidade', 1) }}">
                                            <button type="submit" class="px-6 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-500 text-white text-sm font-semibold shadow-xs transition-colors cursor-pointer">
                                                Comprar agora
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                @error('quantidade')
                                    <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror

                                <script>
                                    (function () {
                                        const qtdInput = document.getElementById('quantidade');
                                        const comprarInput = document.getElementById('quantidade-comprar');
                                        if (qtdInput && comprarInput) {
                                            const sync = () => {
                                                comprarInput.value = qtdInput.value || 1;
                                            };
                                            qtdInput.addEventListener('input', sync);
                                            qtdInput.addEventListener('change', sync);
                                        }
                                    })();
                                </script>
                            @else
                                <div class="p-3 rounded-xl bg-red-50 border border-red-200 text-sm font-semibold text-red-700">
                                    Artigo sem stock disponível de momento.
                                </div>
                            @endif
                        @else
                            <div class="p-3 rounded-xl bg-stone-100 border border-stone-200 text-xs font-medium text-stone-600">
                                Conta de administrador: podes gerir este artigo no painel, mas não realizar compras.
                            </div>
                        @endif
                    @else
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 rounded-xl bg-stone-50 border border-stone-200">
                            <p class="text-sm text-stone-600">Inicia sessão na tua conta de cliente para comprar este equipamento.</p>
                            <a href="{{ route('login') }}" class="inline-flex justify-center items-center px-5 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-500 text-white text-sm font-semibold transition-colors">
                                Iniciar sessão para comprar
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    {{-- Equipamentos relacionados da mesma categoria --}}
    @if (isset($relacionados) && $relacionados->isNotEmpty())
        <section class="mt-10">
            <div class="wc-show-top flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-stone-900">Mais em {{ $equipamento->categoria->nome }}</h2>
                <a href="{{ route('categorias.show', $equipamento->categoria) }}" class="text-sm font-semibold text-amber-700 hover:text-amber-800">
                    Ver toda a categoria →
                </a>
            </div>

            <div class="wc-rel-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ($relacionados as $item)
                    <article class="bg-white rounded-2xl border border-stone-200/90 overflow-hidden flex flex-col justify-between hover:border-stone-300 transition-colors shadow-2xs">
                        <div>
                            <div class="wc-rel-thumb w-full h-40 bg-stone-50 p-2 flex items-center justify-center border-b border-stone-100">
                                <img src="{{ $item->imagem_url }}" alt="{{ $item->nome }}" class="max-w-full max-h-full w-auto h-auto object-contain rounded-lg">
                            </div>
                            <div class="p-4">
                                <h3 class="font-bold text-stone-900 text-sm">{{ $item->nome }}</h3>
                                <p class="text-xs text-stone-500 mt-1">{{ $item->nivel_sobrevivencia }}</p>
                            </div>
                        </div>

                        <div class="px-4 py-3 bg-stone-50 border-t border-stone-100 flex items-center justify-between">
                            <span class="font-bold text-sm text-stone-900">{{ number_format($item->preco, 2, ',', '.') }} €</span>
                            <a href="{{ route('equipamentos.show', $item) }}" class="px-3 py-1.5 rounded-lg bg-stone-900 hover:bg-stone-800 text-white text-xs font-semibold transition-colors">
                                Detalhes
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Destaque aleatório obrigatório nas páginas públicas --}}
    @if (! empty($destaqueGlobal))
        <section class="wc-destaque-box mt-10 bg-stone-900 text-white rounded-2xl p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 border border-stone-800 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="wc-destaque-thumb w-16 h-16 bg-stone-800 rounded-xl border border-white/15 p-1 flex items-center justify-center shrink-0">
                    <img src="{{ $destaqueGlobal->imagem_url }}" alt="{{ $destaqueGlobal->nome }}" class="max-w-full max-h-full w-auto h-auto object-contain rounded-lg">
                </div>
                <div>
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-amber-400">Destaque aleatório</span>
                    <p class="font-bold text-white">{{ $destaqueGlobal->nome }}</p>
                    <p class="text-xs text-stone-400">
                        {{ $destaqueGlobal->categoria->nome ?? 'Sem categoria' }} · {{ number_format($destaqueGlobal->preco, 2, ',', '.') }} €
                    </p>
                </div>
            </div>
            <a href="{{ route('equipamentos.show', $destaqueGlobal) }}" class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-500 text-white text-xs font-semibold transition-colors">
                Ver destaque
            </a>
        </section>
    @endif
@endsection
