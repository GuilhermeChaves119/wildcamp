@extends('layouts.reservada')

@section('conteudo')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Gestão de Categorias</h1>
        <a href="{{ route('admin.categorias.create') }}" class="px-4 py-2 rounded bg-amber-600 text-white hover:bg-amber-700">
            + Nova Categoria
        </a>
    </div>

    <div class="bg-white rounded shadow overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b bg-stone-50 text-sm text-stone-600">
                    <th class="p-3">Nome</th>
                    <th class="p-3">Descrição</th>
                    <th class="p-3">Equipamentos</th>
                    <th class="p-3 text-right">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categorias as $categoria)
                    <tr class="border-b last:border-b-0">
                        <td class="p-3 font-medium">{{ $categoria->nome }}</td>
                        <td class="p-3 text-sm text-stone-600">{{ $categoria->descricao ?? '—' }}</td>
                        <td class="p-3 text-sm">{{ $categoria->equipamentos_count }}</td>
                        <td class="p-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.categorias.show', $categoria) }}" class="text-stone-700 hover:underline text-sm">Ver</a>
                            <a href="{{ route('admin.categorias.edit', $categoria) }}" class="text-amber-700 hover:underline text-sm">Editar</a>
                            <form action="{{ route('admin.categorias.destroy', $categoria) }}" method="POST" class="inline" onsubmit="return confirm('Eliminar esta categoria?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-700 hover:underline text-sm">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-6 text-center text-stone-500">Ainda não existem categorias registadas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
