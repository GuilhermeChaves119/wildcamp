@extends('layouts.reservada')

@section('conteudo')
    <h1 class="text-2xl font-bold mb-6">Criar Equipamento</h1>

    <form action="{{ route('admin.equipamentos.store') }}" method="POST" class="bg-white p-6 rounded shadow space-y-4 max-w-2xl">
        @csrf

        <div>
            <label for="categoria_id" class="block text-sm font-medium mb-1">Categoria *</label>
            <select id="categoria_id" name="categoria_id" class="w-full rounded border-stone-300">
                <option value="">-- Seleciona uma categoria --</option>
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id }}" @selected(old('categoria_id') == $categoria->id)>
                        {{ $categoria->nome }}
                    </option>
                @endforeach
            </select>
            @error('categoria_id')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="nome" class="block text-sm font-medium mb-1">Nome *</label>
            <input type="text" id="nome" name="nome" value="{{ old('nome') }}" class="w-full rounded border-stone-300">
            @error('nome')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="descricao" class="block text-sm font-medium mb-1">Descrição *</label>
            <textarea id="descricao" name="descricao" rows="4" class="w-full rounded border-stone-300">{{ old('descricao') }}</textarea>
            @error('descricao')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="preco" class="block text-sm font-medium mb-1">Preço (€) *</label>
                <input type="number" step="0.01" id="preco" name="preco" value="{{ old('preco') }}" class="w-full rounded border-stone-300">
                @error('preco')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="stock" class="block text-sm font-medium mb-1">Stock *</label>
                <input type="number" id="stock" name="stock" value="{{ old('stock', 0) }}" class="w-full rounded border-stone-300">
                @error('stock')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="peso_gramas" class="block text-sm font-medium mb-1">Peso (g)</label>
                <input type="number" id="peso_gramas" name="peso_gramas" value="{{ old('peso_gramas') }}" class="w-full rounded border-stone-300">
                @error('peso_gramas')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="nivel_sobrevivencia" class="block text-sm font-medium mb-1">Nível de Sobrevivência *</label>
            <input type="text" id="nivel_sobrevivencia" name="nivel_sobrevivencia" value="{{ old('nivel_sobrevivencia') }}" placeholder="Ex.: Básico, Expedição, Extremo" class="w-full rounded border-stone-300">
            @error('nivel_sobrevivencia')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="imagem_url" class="block text-sm font-medium mb-1">Imagem (Cloudinary) *</label>

            <div class="flex items-center gap-3">
                <button type="button" id="btn_upload_cloudinary" class="px-4 py-2 rounded bg-stone-800 text-white text-sm hover:bg-stone-900">
                    Selecionar no Cloudinary
                </button>
                <span id="cloudinary_status" class="text-xs text-stone-600">
                    {{ old('imagem_url') ? 'Imagem carregada' : 'Nenhuma imagem selecionada' }}
                </span>
            </div>

            <input type="hidden" id="imagem_url" name="imagem_url" value="{{ old('imagem_url') }}">

            <div class="mt-3">
                <img id="preview_imagem"
                     src="{{ old('imagem_url') }}"
                     alt="Pré-visualização da imagem"
                     class="h-32 w-auto rounded border border-stone-200 {{ old('imagem_url') ? '' : 'hidden' }}">
            </div>

            @error('imagem_url')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
            @error('imagem')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="px-4 py-2 rounded bg-amber-600 text-white hover:bg-amber-700">Guardar</button>
            <a href="{{ route('admin.equipamentos.index') }}" class="px-4 py-2 rounded border border-stone-300 text-stone-700 hover:bg-stone-50">Cancelar</a>
        </div>
    </form>

    <script src="https://upload-widget.cloudinary.com/latest/global/all.js" type="text/javascript"></script>
    <script>
        (function () {
            const btnUpload = document.getElementById('btn_upload_cloudinary');
            const inputImagemUrl = document.getElementById('imagem_url');
            const previewImagem = document.getElementById('preview_imagem');
            const statusText = document.getElementById('cloudinary_status');

            if (!btnUpload || typeof cloudinary === 'undefined') return;

            const widget = cloudinary.createUploadWidget({
                cloudName: 'wlqtiact',
                uploadPreset: 'wildcamp_unsigned',
                folder: 'wildcamp/equipamentos',
                multiple: false,
                clientAllowedFormats: ['jpg', 'jpeg', 'png', 'webp'],
                maxFileSize: 2000000
            }, (error, result) => {
                if (!error && result && result.event === 'success') {
                    const url = result.info.secure_url;
                    inputImagemUrl.value = url;
                    previewImagem.src = url;
                    previewImagem.classList.remove('hidden');
                    statusText.textContent = 'Imagem enviada para o Cloudinary';
                }
            });

            btnUpload.addEventListener('click', function () {
                widget.open();
            });
        })();
    </script>
@endsection
