@extends('layouts.reservada')

@section('conteudo')
    <h1 class="text-2xl font-bold mb-6">Editar Categoria</h1>

    <form action="{{ route('admin.categorias.update', $categoria) }}" method="POST" class="bg-white p-6 rounded shadow space-y-4 max-w-xl">
        @csrf
        @method('PUT')

        <div>
            <label for="nome" class="block text-sm font-medium mb-1">Nome *</label>
            <input type="text" id="nome" name="nome" value="{{ old('nome', $categoria->nome) }}" class="w-full rounded border-stone-300">
            @error('nome')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="descricao" class="block text-sm font-medium mb-1">Descrição</label>
            <textarea id="descricao" name="descricao" rows="4" class="w-full rounded border-stone-300">{{ old('descricao', $categoria->descricao) }}</textarea>
            @error('descricao')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="px-4 py-2 rounded bg-amber-600 text-white hover:bg-amber-700">Atualizar</button>
            <a href="{{ route('admin.categorias.index') }}" class="px-4 py-2 rounded border border-stone-300 text-stone-700 hover:bg-stone-50">Cancelar</a>
        </div>
    </form>
@endsection
