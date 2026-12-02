@extends('layouts.reservada')

@section('conteudo')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">{{ $categoria->nome }}</h1>
        <a href="{{ route('admin.categorias.index') }}" class="text-sm text-stone-700 hover:underline">← Voltar às categorias</a>
    </div>

    <div class="bg-white p-6 rounded shadow mb-6">
        <p class="text-stone-700">{{ $categoria->descricao ?? 'Sem descrição.' }}</p>
    </div>

    <h2 class="text-lg font-semibold mb-3">Equipamentos nesta categoria</h2>
    <div class="bg-white rounded shadow overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b bg-stone-50 text-sm text-stone-600">
                    <th class="p-3">Nome</th>
                    <th class="p-3">Nível</th>
                    <th class="p-3">Preço</th>
                    <th class="p-3">Stock</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categoria->equipamentos as $equipamento)
                    <tr class="border-b last:border-b-0">
                        <td class="p-3 font-medium">{{ $equipamento->nome }}</td>
                        <td class="p-3 text-sm">{{ $equipamento->nivel_sobrevivencia }}</td>
                        <td class="p-3 text-sm">{{ number_format($equipamento->preco, 2, ',', '.') }} €</td>
                        <td class="p-3 text-sm">{{ $equipamento->stock }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-6 text-center text-stone-500">Sem equipamentos associados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
