@extends('layouts.publica')

@section('conteudo')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">O Meu Carrinho</h1>
        <a href="{{ route('home') }}" class="text-sm text-amber-700 hover:underline">Continuar a explorar</a>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 space-y-1">
            @foreach ($errors->all() as $erro)
                <p>{{ $erro }}</p>
            @endforeach
        </div>
    @endif

    @if (empty($itens))
        <div class="bg-white rounded-xl border border-stone-200 p-8 text-center">
            <p class="text-stone-600 mb-4">Ainda não tens equipamentos no carrinho.</p>
            <a href="{{ route('home') }}" class="inline-block px-4 py-2 rounded-lg bg-amber-600 hover:bg-amber-500 text-white text-sm font-medium">
                Ver catálogo
            </a>
        </div>
    @else
        <div class="bg-white rounded-xl border border-stone-200 overflow-hidden shadow-sm">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-stone-50 border-b border-stone-200 text-stone-600">
                    <tr>
                        <th class="py-3 px-4">Equipamento</th>
                        <th class="py-3 px-4">Preço unit.</th>
                        <th class="py-3 px-4">Quantidade</th>
                        <th class="py-3 px-4">Subtotal</th>
                        <th class="py-3 px-4 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach ($itens as $item)
                        <tr>
                            <td class="py-3 px-4 font-medium">
                                <a href="{{ route('equipamentos.show', $item['equipamento']) }}" class="hover:underline">
                                    {{ $item['equipamento']->nome }}
                                </a>
                                <p class="text-xs text-stone-500">Stock disponível: {{ $item['equipamento']->stock }}</p>
                            </td>
                            <td class="py-3 px-4">{{ number_format($item['preco_unitario'], 2, ',', '.') }} €</td>
                            <td class="py-3 px-4">
                                <form action="{{ route('carrinho.atualizar', $item['equipamento']) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantidade" min="1" max="{{ max(1, $item['equipamento']->stock) }}"
                                           value="{{ $item['quantidade'] }}"
                                           class="w-20 rounded border-stone-300 text-sm">
                                    <button type="submit" class="px-2.5 py-1 rounded bg-stone-800 hover:bg-stone-700 text-white text-xs">
                                        Atualizar
                                    </button>
                                </form>
                            </td>
                            <td class="py-3 px-4 font-semibold">{{ number_format($item['subtotal'], 2, ',', '.') }} €</td>
                            <td class="py-3 px-4 text-right">
                                <form action="{{ route('carrinho.remover', $item['equipamento']) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-red-600 hover:underline">Remover</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="p-4 bg-stone-50 border-t border-stone-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="text-base font-bold">
                    Total ({{ $totalItens }} {{ $totalItens === 1 ? 'artigo' : 'artigos' }}):
                    <span class="text-amber-700">{{ number_format($subtotalGeral, 2, ',', '.') }} €</span>
                </div>

                <form action="{{ route('carrinho.finalizar') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-5 py-2.5 rounded-lg bg-amber-600 hover:bg-amber-500 text-white text-sm font-semibold">
                        Finalizar compra
                    </button>
                </form>
            </div>
        </div>
    @endif
@endsection
