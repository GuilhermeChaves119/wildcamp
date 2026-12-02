@extends('layouts.reservada')

@section('conteudo')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">{{ $equipamento->nome }}</h1>
        <a href="{{ route('admin.equipamentos.index') }}" class="text-sm text-stone-700 hover:underline">← Voltar aos equipamentos</a>
    </div>

    <div class="bg-white p-6 rounded shadow grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <img src="{{ $equipamento->imagem_url }}" alt="{{ $equipamento->nome }}" class="w-full max-h-96 object-cover rounded border">
        </div>
        <div class="space-y-3">
            <p><span class="font-semibold">Categoria:</span> {{ $equipamento->categoria->nome ?? '—' }}</p>
            <p><span class="font-semibold">Nível de Sobrevivência:</span> {{ $equipamento->nivel_sobrevivencia }}</p>
            <p><span class="font-semibold">Preço:</span> {{ number_format($equipamento->preco, 2, ',', '.') }} €</p>
            <p><span class="font-semibold">Stock:</span> {{ $equipamento->stock }}</p>
            <p><span class="font-semibold">Peso:</span> {{ $equipamento->peso_gramas ? $equipamento->peso_gramas . ' g' : '—' }}</p>
            <div class="pt-2">
                <p class="font-semibold mb-1">Descrição</p>
                <p class="text-stone-700">{{ $equipamento->descricao }}</p>
            </div>
        </div>
    </div>
@endsection
