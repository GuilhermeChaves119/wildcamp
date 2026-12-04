@extends('layouts.publica')

@section('conteudo')
    <style>
        .wc-hero {
            background: #1c1917;
            color: #ffffff;
            border: 1px solid #292524;
            border-radius: 16px;
            padding: 28px;
            margin-bottom: 28px;
        }
        @media (min-width: 640px) {
            .wc-hero {
                padding: 36px;
            }
        }
        .wc-hero-destaque {
            margin-top: 28px;
            padding-top: 24px;
            border-top: 1px solid #292524;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .wc-hero-destaque-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .wc-hero-destaque-left img {
            width: 76px;
            height: 76px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid #44403c;
            flex-shrink: 0;
        }
        .wc-cats {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin-bottom: 24px;
        }
        .wc-filter-box {
            background: #ffffff;
            border: 1px solid #e7e5e4;
            border-radius: 16px;
            padding: 18px;
            margin-bottom: 28px;
        }
        .wc-filter-form {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
            align-items: end;
        }
        @media (min-width: 768px) {
            .wc-filter-form {
                grid-template-columns: 6fr 4fr 2fr;
            }
        }
        .wc-filter-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .wc-sort-bar {
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid #f5f5f4;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-size: 14px;
        }
        .wc-sort-buttons {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px;
        }
        .wc-catalog-grid {
            display: grid;
            grid-template-columns: repeat(1, minmax(0, 1fr));
            gap: 24px;
        }
        @media (min-width: 640px) {
            .wc-catalog-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        @media (min-width: 1024px) {
            .wc-catalog-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }
        .wc-product-card {
            background: #ffffff;
            border: 1px solid #e7e5e4;
            border-radius: 16px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .wc-product-thumb {
            display: block;
            width: 100%;
            height: 208px;
            background: #f5f5f4;
            overflow: hidden;
        }
        .wc-product-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .wc-product-footer {
            padding: 14px 20px;
            background: #fafaf9;
            border-top: 1px solid #f5f5f4;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
    </style>

    @php
        $destaqueAtivo = $destaqueGlobal ?? $destaque ?? null;
    @endphp

    <section class="wc-hero rounded-2xl bg-stone-900 text-white p-6 sm:p-10 mb-8 border border-stone-800">
        <div class="max-w-3xl space-y-4">
            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-amber-500 text-stone-950">
                Campismo Selvagem · Outdoor · Sobrevivência
            </span>

            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">
                Equipa-te para explorar sem limites.
            </h1>

            <p class="text-stone-300 text-base leading-relaxed">
                Equipamento técnico, vestuário resistente e acessórios essenciais para trilhos, campismo selvagem e sobrevivência.
            </p>

            <div class="pt-2 flex flex-wrap gap-3">
                <a href="#catalogo" class="px-5 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-500 text-white text-sm font-semibold">
                    Ver catálogo
                </a>
                <a href="{{ route('contacto') }}" class="px-5 py-2.5 rounded-xl bg-stone-800 hover:bg-stone-700 text-white text-sm font-medium">
                    Contacto
                </a>
            </div>
        </div>

        @if ($destaqueAtivo)
            <div class="wc-hero-destaque mt-8 pt-6 border-t border-stone-800 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="wc-hero-destaque-left flex items-center gap-4">
                    <img src="{{ $destaqueAtivo->imagem_url }}" alt="{{ $destaqueAtivo->nome }}" class="w-20 h-20 object-cover rounded-xl border border-stone-700">
                    <div>
                        <span class="text-xs font-semibold text-amber-400 uppercase">Destaque do momento</span>
                        <h2 class="text-lg font-bold text-white">{{ $destaqueAtivo->nome }}</h2>
                        <p class="text-xs text-stone-400">{{ $destaqueAtivo->categoria->nome ?? 'Sem categoria' }} · {{ $destaqueAtivo->nivel_sobrevivencia }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <span class="text-xl font-bold text-amber-400">{{ number_format($destaqueAtivo->preco, 2, ',', '.') }} €</span>
                    <a href="{{ route('equipamentos.show', $destaqueAtivo) }}" class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-500 text-white text-sm font-semibold">
                        Detalhes
                    </a>
                </div>
            </div>
        @endif
    </section>

    @if ($categorias->isNotEmpty())
        <div class="wc-cats flex flex-wrap items-center gap-2 mb-6">
            <a href="{{ route('home', array_filter(['pesquisa' => $pesquisa, 'ordenar_por' => $ordenarPor, 'direcao' => $direcao])) }}"
               class="px-3.5 py-1.5 rounded-full text-xs font-semibold border {{ empty($categoriaId) ? 'bg-stone-900 text-white border-stone-900' : 'bg-white text-stone-700 border-stone-300' }}">
                Todas
            </a>
            @foreach ($categorias as $cat)
                <a href="{{ route('home', array_filter(['categoria' => $cat->id, 'pesquisa' => $pesquisa, 'ordenar_por' => $ordenarPor, 'direcao' => $direcao])) }}"
                   class="px-3.5 py-1.5 rounded-full text-xs font-semibold border {{ $categoriaId == $cat->id ? 'bg-amber-600 text-white border-amber-600' : 'bg-white text-stone-700 border-stone-300' }}">
                    {{ $cat->nome }}
                </a>
            @endforeach
        </div>
    @endif

    <section id="catalogo" class="wc-filter-box bg-white rounded-2xl border border-stone-200 p-4 sm:p-5 mb-8">
        <form method="GET" action="{{ route('home') }}" class="wc-filter-form grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
            <input type="hidden" name="ordenar_por" value="{{ $ordenarPor }}">
            <input type="hidden" name="direcao" value="{{ $direcao }}">

            <div class="md:col-span-6">
                <label for="pesquisa" class="block text-xs font-semibold uppercase text-stone-500 mb-1">
                    Pesquisar
                </label>
                <input
                    type="text"
                    id="pesquisa"
                    name="pesquisa"
                    value="{{ $pesquisa }}"
                    placeholder="Ex.: tenda, mochila, faca..."
                    class="w-full rounded-xl border-stone-300 text-sm px-3 py-2"
                >
            </div>

            <div class="md:col-span-4">
                <label for="categoria" class="block text-xs font-semibold uppercase text-stone-500 mb-1">
                    Categoria
                </label>
                <select id="categoria" name="categoria" class="w-full rounded-xl border-stone-300 text-sm px-3 py-2">
                    <option value="">Todas as categorias</option>
                    @foreach ($categorias as $cat)
                        <option value="{{ $cat->id }}" @selected($categoriaId == $cat->id)>{{ $cat->nome }}</option>
                    @endforeach
                </select>
            </div>

            <div class="wc-filter-actions md:col-span-2 flex gap-2">
                <button type="submit" class="w-full px-4 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold cursor-pointer">
                    Filtrar
                </button>
                @if ($pesquisa !== '' || ! empty($categoriaId))
                    <a href="{{ route('home') }}" class="px-3 py-2.5 rounded-xl border border-stone-300 text-stone-700 text-sm" title="Limpar filtros">
                        ✕
                    </a>
                @endif
            </div>
        </form>

        <div class="wc-sort-bar mt-4 pt-4 border-t border-stone-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-sm">
            <p class="text-stone-600">
                <strong class="text-stone-900">{{ $equipamentos->count() }}</strong> equipamento(s) encontrado(s)
            </p>

            <div class="wc-sort-buttons flex flex-wrap items-center gap-1.5">
                <span class="text-stone-500 text-xs mr-1">Ordenar:</span>
                <a href="{{ route('home', array_merge(request()->query(), ['ordenar_por' => 'preco', 'direcao' => 'asc'])) }}"
                   class="px-3 py-1.5 rounded-lg border text-xs {{ ($ordenarPor === 'preco' && $direcao === 'asc') ? 'bg-stone-900 text-white border-stone-900 font-semibold' : 'bg-white text-stone-700 border-stone-300' }}">
                    Preço ↑
                </a>
                <a href="{{ route('home', array_merge(request()->query(), ['ordenar_por' => 'preco', 'direcao' => 'desc'])) }}"
                   class="px-3 py-1.5 rounded-lg border text-xs {{ ($ordenarPor === 'preco' && $direcao === 'desc') ? 'bg-stone-900 text-white border-stone-900 font-semibold' : 'bg-white text-stone-700 border-stone-300' }}">
                    Preço ↓
                </a>
                <a href="{{ route('home', array_merge(request()->query(), ['ordenar_por' => 'nome', 'direcao' => 'asc'])) }}"
                   class="px-3 py-1.5 rounded-lg border text-xs {{ ($ordenarPor === 'nome' && $direcao === 'asc') ? 'bg-stone-900 text-white border-stone-900 font-semibold' : 'bg-white text-stone-700 border-stone-300' }}">
                    A–Z
                </a>
                <a href="{{ route('home', array_merge(request()->query(), ['ordenar_por' => 'nome', 'direcao' => 'desc'])) }}"
                   class="px-3 py-1.5 rounded-lg border text-xs {{ ($ordenarPor === 'nome' && $direcao === 'desc') ? 'bg-stone-900 text-white border-stone-900 font-semibold' : 'bg-white text-stone-700 border-stone-300' }}">
                    Z–A
                </a>
            </div>
        </div>
    </section>

    <section class="wc-catalog-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($equipamentos as $equipamento)
            <article class="wc-product-card bg-white rounded-2xl border border-stone-200 overflow-hidden flex flex-col justify-between">
                <div>
                    <a href="{{ route('equipamentos.show', $equipamento) }}" class="wc-product-thumb block bg-stone-100 h-52 overflow-hidden">
                        <img src="{{ $equipamento->imagem_url }}" alt="{{ $equipamento->nome }}" class="w-full h-full object-cover">
                    </a>

                    <div class="p-5 space-y-2">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-semibold text-amber-700">{{ $equipamento->categoria->nome ?? 'Sem categoria' }}</span>
                            <span class="text-stone-500">{{ $equipamento->nivel_sobrevivencia }}</span>
                        </div>

                        <h2 class="text-lg font-bold text-stone-900">
                            <a href="{{ route('equipamentos.show', $equipamento) }}" class="hover:text-amber-700">
                                {{ $equipamento->nome }}
                            </a>
                        </h2>

                        <p class="text-sm text-stone-600 line-clamp-2">
                            {{ $equipamento->descricao }}
                        </p>
                    </div>
                </div>

                <div class="wc-product-footer px-5 py-4 bg-stone-50 border-t border-stone-100 flex items-center justify-between">
                    <div>
                        <span class="text-lg font-extrabold text-stone-900">{{ number_format($equipamento->preco, 2, ',', '.') }} €</span>
                        @if ($equipamento->stock <= 0)
                            <span class="ml-2 text-xs font-semibold text-red-600">Esgotado</span>
                        @endif
                    </div>

                    <a href="{{ route('equipamentos.show', $equipamento) }}" class="px-4 py-2 rounded-xl bg-stone-900 hover:bg-amber-600 text-white text-xs font-semibold">
                        Ver artigo
                    </a>
                </div>
            </article>
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-stone-200 p-10 text-center space-y-2">
                <p class="font-bold text-stone-900">Ainda não existem equipamentos disponíveis</p>
                <p class="text-sm text-stone-500">Adiciona categorias e equipamentos na área de administração para preencher a loja.</p>
            </div>
        @endforelse
    </section>
@endsection
