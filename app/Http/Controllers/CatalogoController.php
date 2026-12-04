<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Equipamento;
use Illuminate\Http\Request;

class CatalogoController extends Controller
{
    private function destaqueAleatorio(): ?Equipamento
    {
        return Equipamento::with('categoria')
            ->inRandomOrder()
            ->first();
    }

    public function index(Request $request)
    {
        $pesquisa = trim((string) $request->input('pesquisa', ''));
        $categoriaId = $request->input('categoria');
        $ordenarPor = $request->input('ordenar_por', 'nome');
        $direcao = strtolower((string) $request->input('direcao', 'asc')) === 'desc' ? 'desc' : 'asc';

        $colunasPermitidas = ['nome', 'preco', 'created_at'];
        if (! in_array($ordenarPor, $colunasPermitidas, true)) {
            $ordenarPor = 'nome';
        }

        // Destaque aleatório sem cache a cada refresh
        $destaque = $this->destaqueAleatorio();
        $destaqueGlobal = $destaque;

        $query = Equipamento::with('categoria');

        if ($pesquisa !== '') {
            $query->where(function ($q) use ($pesquisa) {
                $q->where('nome', 'like', '%' . $pesquisa . '%')
                  ->orWhere('descricao', 'like', '%' . $pesquisa . '%')
                  ->orWhere('nivel_sobrevivencia', 'like', '%' . $pesquisa . '%');
            });
        }

        if (! empty($categoriaId)) {
            $query->where('categoria_id', $categoriaId);
        }

        $equipamentos = $query->orderBy($ordenarPor, $direcao)->get();
        $categorias = Categoria::orderBy('nome')->get();

        return view('publica.home', compact(
            'destaque',
            'destaqueGlobal',
            'equipamentos',
            'categorias',
            'pesquisa',
            'categoriaId',
            'ordenarPor',
            'direcao'
        ));
    }

    public function show(Equipamento $equipamento)
    {
        $equipamento->load('categoria');

        $relacionados = Equipamento::with('categoria')
            ->where('categoria_id', $equipamento->categoria_id)
            ->where('id', '!=', $equipamento->id)
            ->take(4)
            ->get();

        $destaqueGlobal = $this->destaqueAleatorio();

        return view('publica.show', compact('equipamento', 'relacionados', 'destaqueGlobal'));
    }

    public function categoria(Categoria $categoria)
    {
        $categoria->load('equipamentos');
        $destaqueGlobal = $this->destaqueAleatorio();

        return view('publica.categoria', compact('categoria', 'destaqueGlobal'));
    }

    public function contacto()
    {
        $destaqueGlobal = $this->destaqueAleatorio();

        return view('publica.contacto', compact('destaqueGlobal'));
    }
}
