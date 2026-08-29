<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Dinossauro;
use Illuminate\Http\Request;

class apiDinossauros extends Controller
{
    // Armazena um novo registro no BD
    public function store(Request $req)
    {
        $novoDino = Dinossauro::create($req->all());
        // Boa prática: o STORE devolve o registro em JSON com código http 201
        return response()->json($novoDino, 201);
    }

    // Visualiza todos os registros
    public function index()
    {
        return response()->json(Dinossauro::all(), 200);
    }

    // Visualiza o registro $id
    public function show($id)
    {
        $dino = Dinossauro::find($id);

        if ($dino !== null) {
            return response()->json($dino, 200);
        } else {
            return response()->json(['erro' => 'Dinossauro não encontrado.'], 404);
        }
    }

    // Altera o registro $id
    public function update(Request $req, $id)
    {
        $dino = Dinossauro::find($id);

        if ($dino && $dino->update($req->all())) {
            return response()->json(['mensagem' => 'OK', 'dados' => $dino], 200);
        } else {
            return response()->json(['erro' => 'Dinossauro não encontrado para atualização.'], 404);
        }
    }

    // Exclui o registro $id
    public function destroy($id)
    {
        $dinoEncontrado = Dinossauro::find($id);

        if ($dinoEncontrado) {
            if ($dinoEncontrado->delete()) {
                return response()->json(['mensagem' => 'OK'], 200);
            } else {
                return response()->json(['erro' => 'Falha ao excluir.'], 400);
            }
        } else {
            return response()->json(['erro' => 'Dinossauro não encontrado para exclusão.'], 404);
        }
    }
}
