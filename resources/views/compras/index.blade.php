@extends('layouts.publica')

@section('conteudo')
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-stone-900">As minhas compras</h1>
        <a href="{{ route('home') }}" class="text-sm font-medium text-stone-600 hover:text-stone-900">
            ← Continuar a comprar
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden">
        @forelse ($compras as $compra)
            <div class="p-4 sm:p-5 border-b last:border-b-0 border-stone-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <p class="text-xs text-stone-400">
                        Compra #{{ $compra->id }} · {{ $compra->created_at->format('d/m/Y H:i') }}
                    </p>
                    <h2 class="font-bold text-stone-900">
                        {{ $compra->equipamento->nome ?? 'Equipamento removido' }}
                    </h2>
                    <p class="text-sm text-stone-600">
                        Quantidade: <strong>{{ $compra->quantidade }}</strong> · Preço unitário: {{ number_format($compra->preco_unitario, 2, ',', '.') }} €
                    </p>
                </div>

                <div class="text-right">
                    <span class="block text-xs text-stone-400">Total</span>
                    <span class="text-lg font-extrabold text-stone-900">
                        {{ number_format($compra->total, 2, ',', '.') }} €
                    </span>
                </div>
            </div>
        @empty
            <div class="p-8 text-center text-sm text-stone-500">
                Ainda não efetuaste nenhuma compra.
            </div>
        @endforelse
    </div>
@endsection
