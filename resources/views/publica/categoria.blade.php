@extends('layouts.publica')

@section('conteudo')
    <div class="mb-6">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-medium text-stone-600 hover:text-stone-900">
            ← Voltar ao catálogo
        </a>
    </div>

    <section class="bg-white rounded-2xl border border-stone-200 p-6 sm:p-8 mb-8 shadow-sm">
        <div class="grid grid-cols-1 {{ ! empty($categoria->imagem_url) ? 'lg:grid-cols-3 gap-6 items-center' : '' }}">
            @if (! empty($categoria->imagem_url))
                <div class="lg:col-span-1">
                    <img
                        src="{{ $categoria->imagem_url }}"
                        alt="{{ $categoria->nome }}"
                        class="w-full max-h-64 object-cover rounded-xl border border-stone-200 shadow-sm"
                    >
                </div>
            @endif

            <div class="{{ ! empty($categoria->imagem_url) ? 'lg:col-span-2' : '' }}">
                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 mb-3">
                    Categoria
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-stone-900 tracking-tight">
                    {{ $categoria->nome }}
                </h1>
                @if (! empty($categoria->descricao))
                    <p class="mt-2 text-stone-600 text-sm sm:text-base leading-relaxed">
                        {{ $categoria->descricao }}
                    </p>
                @endif
            </div>
        </div>
    </section>

    <section>
        <h2 class="text-xl font-bold text-stone-900 mb-4">
            Equipamentos nesta categoria ({{ $categoria->equipamentos->count() }})
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($categoria->equipamentos as $item)
                <article class="bg-white rounded-2xl border border-stone-200 overflow-hidden flex flex-col justify-between shadow-sm">
                    <div>
                        <img src="{{ $item->imagem_url }}" alt="{{ $item->nome }}" class="w-full h-48 object-cover">
                        <div class="p-4 space-y-1.5">
                            <h3 class="font-bold text-stone-900">{{ $item->nome }}</h3>
                            <p class="text-xs text-stone-500">Nível: {{ $item->nivel_sobrevivencia }}</p>
                            <p class="text-sm text-stone-600 line-clamp-2">{{ $item->descricao }}</p>
                        </div>
                    </div>

                    <div class="px-4 py-3 bg-stone-50 border-t border-stone-100 flex items-center justify-between">
                        <span class="font-bold text-stone-900">{{ number_format($item->preco, 2, ',', '.') }} €</span>
                        <a href="{{ route('equipamentos.show', $item) }}" class="px-3 py-1.5 rounded-lg bg-stone-900 hover:bg-stone-800 text-white text-xs font-semibold">
                            Ver detalhes
                        </a>
                    </div>
                </article>
            @empty
                <p class="col-span-full text-sm text-stone-500">
                    Ainda não existem equipamentos nesta categoria.
                </p>
            @endforelse
        </div>
    </section>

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
