@extends('layouts.publica')

@section('conteudo')
    {{-- Navegação de volta --}}
    <div class="mb-6 flex items-center justify-between">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-medium text-stone-600 hover:text-stone-900">
            ← Voltar ao catálogo
        </a>

        @if ($equipamento->categoria)
            <a href="{{ route('categorias.show', $equipamento->categoria) }}" class="text-xs font-semibold px-3 py-1 rounded-full bg-amber-100 text-amber-800 hover:bg-amber-200 transition-colors">
                Categoria: {{ $equipamento->categoria->nome }}
            </a>
        @endif
    </div>

    {{-- Cartão principal do Equipamento --}}
    <section class="bg-white rounded-2xl border border-stone-200 overflow-hidden shadow-sm">
        <div class="grid grid-cols-1 lg:grid-cols-2">
            {{-- Imagem em dimensões maiores (requisito do enunciado) --}}
            <div class="bg-stone-100 flex items-center justify-center p-6 sm:p-8 border-b lg:border-b-0 lg:border-r border-stone-200">
                <img
                    src="{{ $equipamento->imagem_url }}"
                    alt="{{ $equipamento->nome }}"
                    class="w-full max-h-[440px] object-cover rounded-xl shadow-sm"
                >
            </div>

            {{-- Informação e Compra --}}
            <div class="p-6 sm:p-8 flex flex-col justify-between space-y-6">
                <div class="space-y-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-stone-900 text-white">
                            Nível: {{ $equipamento->nivel_sobrevivencia }}
                        </span>

                        @if ($equipamento->stock > 0)
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                Em stock ({{ $equipamento->stock }} un.)
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">
                                Esgotado
                            </span>
                        @endif
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-extrabold text-stone-900 tracking-tight">
                        {{ $equipamento->nome }}
                    </h1>

                    <p class="text-3xl font-extrabold text-amber-600">
                        {{ number_format($equipamento->preco, 2, ',', '.') }} €
                    </p>

                    <div class="pt-2 border-t border-stone-100">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-stone-400 mb-2">Descrição</h2>
                        <p class="text-stone-600 text-sm sm:text-base leading-relaxed">
                            {{ $equipamento->descricao }}
                        </p>
                    </div>

                    {{-- Ficha técnica rápida --}}
                    <div class="grid grid-cols-2 gap-3 pt-2">
                        <div class="p-3 rounded-xl bg-stone-50 border border-stone-200/70">
                            <span class="block text-[11px] font-semibold uppercase text-stone-400">Categoria</span>
                            <span class="text-sm font-bold text-stone-800">{{ $equipamento->categoria->nome ?? 'Sem categoria' }}</span>
                        </div>

                        <div class="p-3 rounded-xl bg-stone-50 border border-stone-200/70">
                            <span class="block text-[11px] font-semibold uppercase text-stone-400">Peso</span>
                            <span class="text-sm font-bold text-stone-800">
                                {{ $equipamento->peso_gramas ? $equipamento->peso_gramas . ' g' : 'Não especificado' }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Área de Compra (consoante perfil guest / user / admin) --}}
                <div class="pt-5 border-t border-stone-200">
                    @auth
                        @if (auth()->user()->isCliente())
                            @if ($equipamento->stock > 0)
                                <form method="POST" action="{{ route('compras.store', $equipamento) }}" class="flex flex-wrap items-end gap-4">
                                    @csrf
                                    <div>
                                        <label for="quantidade" class="block text-xs font-bold uppercase tracking-wider text-stone-500 mb-1.5">
                                            Quantidade
                                        </label>
                                        <input
                                            type="number"
                                            id="quantidade"
                                            name="quantidade"
                                            min="1"
                                            max="{{ $equipamento->stock }}"
                                            value="{{ old('quantidade', 1) }}"
                                            class="w-28 rounded-xl border-stone-300 text-sm font-semibold text-stone-900 focus:border-amber-500 focus:ring-amber-500"
                                        >
                                    </div>

                                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-500 text-white text-sm font-semibold shadow-sm transition-colors">
                                        Comprar agora
                                    </button>
                                </form>

                                @error('quantidade')
                                    <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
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
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-stone-900">Mais em {{ $equipamento->categoria->nome }}</h2>
                <a href="{{ route('categorias.show', $equipamento->categoria) }}" class="text-sm font-semibold text-amber-700 hover:text-amber-800">
                    Ver toda a categoria →
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ($relacionados as $item)
                    <article class="bg-white rounded-2xl border border-stone-200 overflow-hidden flex flex-col justify-between hover:border-stone-300 transition-colors">
                        <div>
                            <img src="{{ $item->imagem_url }}" alt="{{ $item->nome }}" class="w-full h-40 object-cover">
                            <div class="p-4">
                                <h3 class="font-bold text-stone-900 text-sm">{{ $item->nome }}</h3>
                                <p class="text-xs text-stone-500 mt-1">{{ $item->nivel_sobrevivencia }}</p>
                            </div>
                        </div>

                        <div class="px-4 py-3 bg-stone-50 border-t border-stone-100 flex items-center justify-between">
                            <span class="font-bold text-sm text-stone-900">{{ number_format($item->preco, 2, ',', '.') }} €</span>
                            <a href="{{ route('equipamentos.show', $item) }}" class="px-3 py-1.5 rounded-lg bg-stone-900 hover:bg-stone-800 text-white text-xs font-semibold">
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
        <section class="mt-10 bg-stone-900 text-white rounded-2xl p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 border border-stone-800">
            <div class="flex items-center gap-4">
                <img src="{{ $destaqueGlobal->imagem_url }}" alt="{{ $destaqueGlobal->nome }}" class="w-16 h-16 object-cover rounded-xl border border-white/15">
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
