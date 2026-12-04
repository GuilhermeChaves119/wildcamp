<?php

use App\Http\Controllers\Admin\CategoriaAdminController;
use App\Http\Controllers\Admin\EquipamentoAdminController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogoController::class, 'index'])->name('home');
Route::get('/equipamentos/{equipamento}', [CatalogoController::class, 'show'])->name('equipamentos.show');
Route::get('/categorias/{categoria}', [CatalogoController::class, 'categoria'])->name('categorias.show');
Route::get('/contacto', [CatalogoController::class, 'contacto'])->name('contacto');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/carrinho', [CompraController::class, 'carrinho'])->name('carrinho.index');
    Route::post('/carrinho/{equipamento}/adicionar', [CompraController::class, 'adicionarCarrinho'])->name('carrinho.adicionar');
    Route::patch('/carrinho/{equipamento}', [CompraController::class, 'atualizarCarrinho'])->name('carrinho.atualizar');
    Route::delete('/carrinho/{equipamento}', [CompraController::class, 'removerCarrinho'])->name('carrinho.remover');
    Route::post('/carrinho/finalizar', [CompraController::class, 'finalizarCarrinho'])->name('carrinho.finalizar');

    Route::get('/minhas-compras', [CompraController::class, 'index'])->name('compras.index');
    Route::post('/equipamentos/{equipamento}/comprar', [CompraController::class, 'store'])->name('compras.store');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('categorias', CategoriaAdminController::class);
        Route::resource('equipamentos', EquipamentoAdminController::class);
    });

require __DIR__.'/auth.php';



