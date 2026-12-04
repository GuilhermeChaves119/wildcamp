<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use App\Models\Equipamento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CompraController extends Controller
{
    private const SESSION_KEY = 'wildcamp_carrinho';

    private function bloquearAdmin(Request $request): void
    {
        if ($request->user()->isAdmin()) {
            abort(403, 'Administradores não podem realizar compras.');
        }
    }

    public function index(Request $request)
    {
        $this->bloquearAdmin($request);

        $compras = Compra::with('equipamento.categoria')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('compras.index', compact('compras'));
    }

    public function carrinho(Request $request)
    {
        $this->bloquearAdmin($request);

        $sessao = $request->session()->get(self::SESSION_KEY, []);
        $equipamentos = Equipamento::with('categoria')
            ->whereIn('id', array_keys($sessao))
            ->get()
            ->keyBy('id');

        $itens = [];
        $subtotalGeral = 0.0;
        $totalItens = 0;

        foreach ($sessao as $equipamentoId => $qtd) {
            $equipamento = $equipamentos->get((int) $equipamentoId);
            if (! $equipamento) {
                continue;
            }

            $quantidade = max(1, (int) $qtd);
            $precoUnitario = (float) $equipamento->preco;
            $subtotal = round($precoUnitario * $quantidade, 2);

            $itens[] = [
                'equipamento' => $equipamento,
                'quantidade' => $quantidade,
                'preco_unitario' => $precoUnitario,
                'subtotal' => $subtotal,
            ];

            $subtotalGeral = round($subtotalGeral + $subtotal, 2);
            $totalItens += $quantidade;
        }

        return view('compras.compras', compact('itens', 'subtotalGeral', 'totalItens'));
    }

    public function adicionarCarrinho(Request $request, Equipamento $equipamento)
    {
        $this->bloquearAdmin($request);

        $dados = $request->validate([
            'quantidade' => ['nullable', 'integer', 'min:1'],
        ], [
            'quantidade.integer' => 'A quantidade tem de ser um número inteiro.',
            'quantidade.min' => 'A quantidade mínima é :min.',
        ]);

        $quantidadeAdicional = (int) ($dados['quantidade'] ?? 1);
        $carrinho = $request->session()->get(self::SESSION_KEY, []);
        $quantidadeAtual = (int) ($carrinho[$equipamento->id] ?? 0);
        $novaQuantidade = $quantidadeAtual + $quantidadeAdicional;

        if ($equipamento->stock < $novaQuantidade) {
            return back()->withErrors([
                'quantidade' => "Stock insuficiente para {$equipamento->nome} (disponível: {$equipamento->stock}).",
            ]);
        }

        $carrinho[$equipamento->id] = $novaQuantidade;
        $request->session()->put(self::SESSION_KEY, $carrinho);

        return redirect()
            ->route('carrinho.index')
            ->with('sucesso', 'Equipamento adicionado ao carrinho.');
    }

    public function atualizarCarrinho(Request $request, Equipamento $equipamento)
    {
        $this->bloquearAdmin($request);

        $dados = $request->validate([
            'quantidade' => ['required', 'integer', 'min:1'],
        ], [
            'quantidade.required' => 'Indica uma quantidade válida.',
            'quantidade.integer' => 'A quantidade tem de ser um número inteiro.',
            'quantidade.min' => 'A quantidade mínima é :min.',
        ]);

        $quantidade = (int) $dados['quantidade'];

        if ($equipamento->stock < $quantidade) {
            return back()->withErrors([
                'quantidade' => "Stock insuficiente para {$equipamento->nome} (disponível: {$equipamento->stock}).",
            ]);
        }

        $carrinho = $request->session()->get(self::SESSION_KEY, []);
        $carrinho[$equipamento->id] = $quantidade;
        $request->session()->put(self::SESSION_KEY, $carrinho);

        return back()->with('sucesso', 'Quantidade atualizada.');
    }

    public function removerCarrinho(Request $request, Equipamento $equipamento)
    {
        $this->bloquearAdmin($request);

        $carrinho = $request->session()->get(self::SESSION_KEY, []);
        unset($carrinho[$equipamento->id]);
        $request->session()->put(self::SESSION_KEY, $carrinho);

        return back()->with('sucesso', 'Item removido do carrinho.');
    }

    public function finalizarCarrinho(Request $request)
    {
        $this->bloquearAdmin($request);

        $carrinho = $request->session()->get(self::SESSION_KEY, []);

        if (empty($carrinho)) {
            return redirect()
                ->route('carrinho.index')
                ->withErrors(['carrinho' => 'O teu carrinho está vazio.']);
        }

        try {
            DB::transaction(function () use ($request, $carrinho) {
                $ids = array_map('intval', array_keys($carrinho));
                $equipamentos = Equipamento::whereIn('id', $ids)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($carrinho as $id => $qtd) {
                    $equipamentoId = (int) $id;
                    $quantidade = (int) $qtd;
                    $item = $equipamentos->get($equipamentoId);

                    if (! $item) {
                        throw ValidationException::withMessages([
                            'carrinho' => 'Um dos equipamentos do carrinho já não existe.',
                        ]);
                    }

                    if ($quantidade < 1 || $item->stock < $quantidade) {
                        throw ValidationException::withMessages([
                            'carrinho' => "Stock insuficiente para {$item->nome} (disponível: {$item->stock}).",
                        ]);
                    }
                }

                foreach ($carrinho as $id => $qtd) {
                    $item = $equipamentos->get((int) $id);
                    $quantidade = (int) $qtd;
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
                }
            });
        } catch (ValidationException $e) {
            return redirect()
                ->route('carrinho.index')
                ->withErrors($e->errors());
        }

        $request->session()->forget(self::SESSION_KEY);

        return redirect()
            ->route('compras.index')
            ->with('sucesso', 'Compra concluída e registada no teu histórico!');
    }

    public function store(Request $request, Equipamento $equipamento)
    {
        $this->bloquearAdmin($request);

        $dados = $request->validate([
            'quantidade' => ['required', 'integer', 'min:1'],
        ], [
            'quantidade.required' => 'Indica a quantidade que pretendes comprar.',
            'quantidade.integer' => 'A quantidade tem de ser um número inteiro.',
            'quantidade.min' => 'A quantidade mínima por compra é :min.',
        ]);

        $quantidade = (int) $dados['quantidade'];

        try {
            DB::transaction(function () use ($request, $equipamento, $quantidade) {
                $item = Equipamento::whereKey($equipamento->id)->lockForUpdate()->firstOrFail();

                if ($item->stock < $quantidade) {
                    throw ValidationException::withMessages([
                        'quantidade' => "Stock insuficiente para a quantidade solicitada (disponível: {$item->stock}).",
                    ]);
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
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        return redirect()
            ->route('compras.index')
            ->with('sucesso', 'Compra registada com sucesso!');
    }
}   
