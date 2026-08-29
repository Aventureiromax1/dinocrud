<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DinossauroController;

// ==========================================
// ROTAS PÚBLICAS / VISÃO GERAL
// ==========================================
Route::get('/', [DinossauroController::class, 'listarPublico'])->name('home');
Route::get('/alistar', [DinossauroController::class, 'adicionarPublico'])->name('dinossauro.adicionar_publico');
Route::post('/dinossauro/salvar', [DinossauroController::class, 'salvarPublico'])->name('dinossauro.salvar_publico');
Route::get('/dinossauros', [DinossauroController::class, 'listarPublico'])->name('dinossauro.lista_publico');
Route::get('/api/buscar-wiki', [DinossauroController::class, 'buscarWiki'])->name('dinossauro.buscar_wiki');

// ==========================================
// ROTAS ADMINISTRATIVAS (CRUD)
// ==========================================
Route::prefix('admin')->group(function () {
    Route::get('/dinossauros', [DinossauroController::class, 'index'])->name('admin.dinossauros');
    Route::get('/dinossauros/adicionar', [DinossauroController::class, 'adicionar'])->name('admin.dinossauros.adicionar');
    Route::post('/dinossauros/salvar', [DinossauroController::class, 'salvar'])->name('admin.dinossauros.salvar');
    Route::get('/dinossauros/editar/{id}', [DinossauroController::class, 'editar'])->name('admin.dinossauros.editar');
    Route::put('/dinossauros/atualizar/{id}', [DinossauroController::class, 'atualizar'])->name('admin.dinossauros.atualizar');
    Route::get('/dinossauros/excluir/{id}', [DinossauroController::class, 'excluir'])->name('admin.dinossauros.excluir');
});
