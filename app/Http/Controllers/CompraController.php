<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use App\Models\Equipamento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CompraController extends Controller
{
    public function index(Request $request)
    {
        if ($request->user()->isAdmin()) {
            abort(403, 'Administradores não realizam compras.');
        }

        $compras = Compra::with('equipamento.categoria')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('compras.index', compact('compras'));
    }

    public function store(Request $request, Equipamento $equipamento)
    {
        if ($request->user()->isAdmin()) {
            abort(403, 'Administradores não podem comprar equipamentos.');
        }

        $dados = $request->validate([
            'quantidade' => ['required', 'integer', 'min:1'],
        ], [
            'quantidade.required' => 'Indica a quantidade que pretendes comprar.',
            'quantidade.integer' => 'A quantidade tem de ser um número inteiro.',
            'quantidade.min' => 'A quantidade mínima por compra é :min.',
        ]);

        $quantidade = (int) $dados['quantidade'];

        DB::transaction(function () use ($request, $equipamento, $quantidade) {
            $item = Equipamento::whereKey($equipamento->id)->lockForUpdate()->firstOrFail();

            if ($item->stock < $quantidade) {
                abort(422, 'Stock insuficiente para a quantidade solicitada.');
            }

            $precoUnitario = (float) $item->preco;
            $total = round($precoUnitario * $quantidade, 2);

            Compra::create([
                'user_id' => $request->user()->id,
                'equipamento_id' => $item->id,
                'quantidade' => $quantidade,
                'preco_unitario' => $precoUnitario,
                'total' => $total,
            ]);

            $item->decrement('stock', $quantidade);
        });

        return redirect()
            ->route('compras.index')
            ->with('sucesso', 'Compra registada com sucesso!');
    }
}
