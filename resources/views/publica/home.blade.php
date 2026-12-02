@extends('layouts.publica')

@section('conteudo')
    <section class="rounded-2xl bg-stone-900 text-white p-6 sm:p-10 mb-8 border border-stone-800">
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

        @if ($destaque)
            <div class="mt-8 pt-6 border-t border-stone-800 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <img src="{{ $destaque->imagem_url }}" alt="{{ $destaque->nome }}" class="w-20 h-20 object-cover rounded-xl border border-stone-700">
                    <div>
                        <span class="text-xs font-semibold text-amber-400 uppercase">Destaque do momento</span>
                        <h2 class="text-lg font-bold text-white">{{ $destaque->nome }}</h2>
                        <p class="text-xs text-stone-400">{{ $destaque->categoria->nome ?? 'Sem categoria' }} · {{ $destaque->nivel_sobrevivencia }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <span class="text-xl font-bold text-amber-400">{{ number_format($destaque->preco, 2, ',', '.') }} €</span>
                    <a href="{{ route('equipamentos.show', $destaque) }}" class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-500 text-white text-sm font-semibold">
                        Detalhes
                    </a>
                </div>
            </div>
        @endif
    </section>

    @if ($categorias->isNotEmpty())
        <div class="flex flex-wrap items-center gap-2 mb-6">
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

    <section id="catalogo" class="bg-white rounded-2xl border border-stone-200 p-4 sm:p-5 mb-8">
        <form method="GET" action="{{ route('home') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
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
                    class="w-full rounded-xl border-stone-300 text-sm"
                >
            </div>

            <div class="md:col-span-4">
                <label for="categoria" class="block text-xs font-semibold uppercase text-stone-500 mb-1">
                    Categoria
                </label>
                <select id="categoria" name="categoria" class="w-full rounded-xl border-stone-300 text-sm">
                    <option value="">Todas as categorias</option>
                    @foreach ($categorias as $cat)
                        <option value="{{ $cat->id }}" @selected($categoriaId == $cat->id)>{{ $cat->nome }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2 flex gap-2">
                <button type="submit" class="w-full px-4 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold">
                    Filtrar
                </button>
                @if ($pesquisa !== '' || ! empty($categoriaId))
                    <a href="{{ route('home') }}" class="px-3 py-2.5 rounded-xl border border-stone-300 text-stone-700 text-sm">
                        ✕
                    </a>
                @endif
            </div>
        </form>

        <div class="mt-4 pt-4 border-t border-stone-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-sm">
            <p class="text-stone-600">
                <strong class="text-stone-900">{{ $equipamentos->count() }}</strong> equipamento(s) encontrado(s)
            </p>

            <div class="flex flex-wrap items-center gap-1.5">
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

    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($equipamentos as $equipamento)
            <article class="bg-white rounded-2xl border border-stone-200 overflow-hidden flex flex-col justify-between">
                <div>
                    <a href="{{ route('equipamentos.show', $equipamento) }}" class="block bg-stone-100 h-52 overflow-hidden">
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

                <div class="px-5 py-4 bg-stone-50 border-t border-stone-100 flex items-center justify-between">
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
