@extends('layouts.reservada')

@section('conteudo')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Gestão de Equipamentos</h1>
        <a href="{{ route('admin.equipamentos.create') }}" class="px-4 py-2 rounded bg-amber-600 text-white hover:bg-amber-700">
            + Novo Equipamento
        </a>
    </div>

    <div class="bg-white rounded shadow overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b bg-stone-50 text-sm text-stone-600">
                    <th class="p-3">Imagem</th>
                    <th class="p-3">Nome</th>
                    <th class="p-3">Categoria</th>
                    <th class="p-3">Nível</th>
                    <th class="p-3">Preço</th>
                    <th class="p-3">Stock</th>
                    <th class="p-3 text-right">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($equipamentos as $equipamento)
                    <tr class="border-b last:border-b-0">
                        <td class="p-3">
                            <img src="{{ $equipamento->imagem_url }}" alt="{{ $equipamento->nome }}" class="w-14 h-14 object-cover rounded border">
                        </td>
                        <td class="p-3 font-medium">{{ $equipamento->nome }}</td>
                        <td class="p-3 text-sm">{{ $equipamento->categoria->nome ?? '—' }}</td>
                        <td class="p-3 text-sm">{{ $equipamento->nivel_sobrevivencia }}</td>
                        <td class="p-3 text-sm">{{ number_format($equipamento->preco, 2, ',', '.') }} €</td>
                        <td class="p-3 text-sm">{{ $equipamento->stock }}</td>
                        <td class="p-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.equipamentos.show', $equipamento) }}" class="text-stone-700 hover:underline text-sm">Ver</a>
                            <a href="{{ route('admin.equipamentos.edit', $equipamento) }}" class="text-amber-700 hover:underline text-sm">Editar</a>
                            <form action="{{ route('admin.equipamentos.destroy', $equipamento) }}" method="POST" class="inline" onsubmit="return confirm('Eliminar este equipamento?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-700 hover:underline text-sm">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-6 text-center text-stone-500">Ainda não existem equipamentos registados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
