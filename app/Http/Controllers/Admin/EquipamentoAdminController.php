<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEquipamentoRequest;
use App\Http\Requests\UpdateEquipamentoRequest;
use App\Models\Categoria;
use App\Models\Equipamento;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class EquipamentoAdminController extends Controller
{
    public function index()
    {
        $equipamentos = Equipamento::with('categoria')->latest()->get();

        return view('admin.equipamentos.index', compact('equipamentos'));
    }

    public function create()
    {
        $categorias = Categoria::orderBy('nome')->get();

        return view('admin.equipamentos.create', compact('categorias'));
    }

    public function store(StoreEquipamentoRequest $request)
    {
        $dados = $request->validated();

        if ($request->filled('imagem_url')) {
            $dados['imagem_url'] = $request->input('imagem_url');
        } elseif ($request->hasFile('imagem')) {
            $dados['imagem_url'] = $this->guardarImagem($request->file('imagem'));
        }

        unset($dados['imagem']);

        Equipamento::create($dados);

        return redirect()
            ->route('admin.equipamentos.index')
            ->with('sucesso', 'Equipamento criado com sucesso.');
    }

    public function show(Equipamento $equipamento)
    {
        $equipamento->load('categoria');

        return view('admin.equipamentos.show', compact('equipamento'));
    }

    public function edit(Equipamento $equipamento)
    {
        $categorias = Categoria::orderBy('nome')->get();

        return view('admin.equipamentos.edit', compact('equipamento', 'categorias'));
    }

    public function update(UpdateEquipamentoRequest $request, Equipamento $equipamento)
    {
        $dados = $request->validated();

        if ($request->filled('imagem_url')) {
            $dados['imagem_url'] = $request->input('imagem_url');
        } elseif ($request->hasFile('imagem')) {
            $dados['imagem_url'] = $this->guardarImagem($request->file('imagem'));
        }

        unset($dados['imagem']);

        $equipamento->update($dados);

        return redirect()
            ->route('admin.equipamentos.index')
            ->with('sucesso', 'Equipamento atualizado com sucesso.');
    }

    public function destroy(Equipamento $equipamento)
    {
        $equipamento->delete();

        return redirect()
            ->route('admin.equipamentos.index')
            ->with('sucesso', 'Equipamento eliminado com sucesso.');
    }

    private function guardarImagem(UploadedFile $ficheiro): string
    {
        $cloudName = env('CLOUDINARY_CLOUD_NAME');
        $apiKey = env('CLOUDINARY_API_KEY');
        $apiSecret = env('CLOUDINARY_API_SECRET');

        if ($cloudName && $apiKey && $apiSecret) {
            $timestamp = time();
            $pasta = 'wildcamp/equipamentos';
            $assinatura = sha1("folder={$pasta}&timestamp={$timestamp}{$apiSecret}");

            $resposta = Http::attach(
                'file',
                file_get_contents($ficheiro->getRealPath()),
                $ficheiro->getClientOriginalName()
            )->post("https://api.cloudinary.com/v1_1/{$cloudName}/image/upload", [
                'api_key' => $apiKey,
                'timestamp' => $timestamp,
                'folder' => $pasta,
                'signature' => $assinatura,
            ]);

            if ($resposta->successful() && ! empty($resposta->json('secure_url'))) {
                return $resposta->json('secure_url');
            }
        }

        $nomeFicheiro = time() . '_' . Str::slug(pathinfo($ficheiro->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $ficheiro->getClientOriginalExtension();
        $ficheiro->move(public_path('equipamentos'), $nomeFicheiro);

        return '/equipamentos/' . $nomeFicheiro;
    }
}
