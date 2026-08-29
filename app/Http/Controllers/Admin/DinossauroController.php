<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Dinossauro;
use Illuminate\Support\Facades\File;

class DinossauroController extends Controller
{
    public function index(Request $req)
    {
        $query = Dinossauro::query();

        if ($req->filled('q')) {
            $busca = $req->input('q');
            $query->where(function($q) use ($busca) {
                $q->where('nome', 'like', "%{$busca}%")
                  ->orWhere('periodo', 'like', "%{$busca}%")
                  ->orWhere('dieta', 'like', "%{$busca}%");
            });
        }

        if ($req->filled('tipo')) {
            $query->where('tipo_cadastro', $req->input('tipo'));
        }

        $rows = $query->orderBy('id', 'desc')->get();
        return view('admin.dinossauros.index', compact('rows'));
    }

    public function adicionar()
    {
        return view('admin.dinossauros.adicionar');
    }

    private function uploadImagem(Request $req)
    {
        if ($req->hasFile('imagem') && $req->file('imagem')->isValid()) {
            $imagem = $req->file('imagem');
            $extensao = $imagem->extension();
            $nomeImagem = md5($imagem->getClientOriginalName() . strtotime("now")) . "." . $extensao;
            
            // Salva na pasta public/img/dinossauros
            $destino = public_path('img/dinossauros');
            if (!File::exists($destino)) {
                File::makeDirectory($destino, 0755, true);
            }
            $imagem->move($destino, $nomeImagem);
            
            return 'img/dinossauros/' . $nomeImagem;
        }
        return null;
    }

    public function salvar(Request $req)
    {
        $dados = $req->all();
        $caminhoImagem = $this->uploadImagem($req);
        
        if ($caminhoImagem) {
            $dados['imagem_url'] = asset($caminhoImagem);
        }

        if (empty($dados['tipo_cadastro'])) {
            $dados['tipo_cadastro'] = 'manual';
        }

        Dinossauro::create($dados);
        return redirect()->route('admin.dinossauros')->with('msg', 'Dinossauro cadastrado com sucesso!');
    }

    public function editar($id)
    {
        $linha = Dinossauro::findOrFail($id);
        return view('admin.dinossauros.editar', compact('linha'));
    }

    public function atualizar(Request $req, $id)
    {
        $linha = Dinossauro::findOrFail($id);
        $dados = $req->all();

        // Se uma nova imagem por arquivo for enviada
        if ($req->hasFile('imagem') && $req->file('imagem')->isValid()) {
            $dados['imagem_url'] = asset($this->uploadImagem($req));
        }

        $linha->update($dados);
        return redirect()->route('admin.dinossauros')->with('msg', 'Dinossauro atualizado com sucesso!');
    }

    public function excluir($id)
    {
        $linha = Dinossauro::findOrFail($id);
        $linha->delete();
        return redirect()->route('admin.dinossauros')->with('msg', 'Dinossauro excluído com sucesso.');
    }

    public function adicionarPublico()
    {
        return view('view_form');
    }

    public function salvarPublico(Request $req)
    {
        $dados = $req->all();
        $caminhoImagem = $this->uploadImagem($req);
        
        if ($caminhoImagem) {
            $dados['imagem_url'] = asset($caminhoImagem);
        }

        if (empty($dados['tipo_cadastro'])) {
            $dados['tipo_cadastro'] = 'manual';
        }

        Dinossauro::create($dados);
        return redirect()->route('dinossauro.lista_publico');
    }

    public function listarPublico(Request $req)
    {
        $query = Dinossauro::query();

        if ($req->filled('q')) {
            $busca = $req->input('q');
            $query->where('nome', 'like', "%{$busca}%")
                  ->orWhere('periodo', 'like', "%{$busca}%")
                  ->orWhere('dieta', 'like', "%{$busca}%");
        }

        $dinossauros = $query->orderBy('id', 'desc')->get();
        return view('view_dinossauros', compact('dinossauros'));
    }

    public function buscarWiki(Request $req)
    {
        $nome = trim($req->input('nome', ''));
        if (!$nome) {
            return response()->json(['erro' => 'Nome não informado.'], 400);
        }

        $opcoesWiki = [
            "http" => [
                "method" => "GET",
                "header" => "User-Agent: DinoCRUD/1.0\r\n",
                "timeout" => 10
            ],
            "ssl" => [
                "verify_peer" => false,
                "verify_peer_name" => false
            ]
        ];
        $contextoWiki = stream_context_create($opcoesWiki);

        $urlBusca = "https://pt.wikipedia.org/w/api.php?action=query&list=search&srsearch=" . urlencode($nome) . "&utf8=&format=json&srlimit=1";
        $respostaBusca = @file_get_contents($urlBusca, false, $contextoWiki);

        if (!$respostaBusca) {
            return response()->json(['erro' => 'Erro ao conectar à Wikipedia.'], 502);
        }

        $dadosBusca = json_decode($respostaBusca, true);
        if (empty($dadosBusca['query']['search'])) {
            return response()->json(['erro' => 'Dinossauro não encontrado na Wikipedia.'], 404);
        }

        $tituloCorrigido = $dadosBusca['query']['search'][0]['title'];

        $urlWiki = "https://pt.wikipedia.org/w/api.php?action=query&prop=extracts|pageimages&exintro&titles=" . urlencode($tituloCorrigido) . "&format=json&explaintext=1&pithumbsize=1000";
        $respostaWiki = @file_get_contents($urlWiki, false, $contextoWiki);
        $dadosWiki = json_decode($respostaWiki, true);

        $descricao = "";
        $periodo = "";
        $dieta = "";
        $imagem_url = "";

        if (isset($dadosWiki['query']['pages'])) {
            $primeiraPagina = reset($dadosWiki['query']['pages']);
            if (isset($primeiraPagina['extract'])) {
                $textoWiki = $primeiraPagina['extract'];
                $descricao = mb_substr($textoWiki, 0, 400) . "...";
                if (preg_match('/(Cretáceo|Jurássico|Triássico|Permiano|Devoniano)/i', $textoWiki, $matches)) {
                    $periodo = ucfirst(strtolower($matches[0]));
                }
                if (preg_match('/(carnívoro|herbívoro|onívoro|piscívoro)/i', $textoWiki, $matches)) {
                    $dieta = ucfirst(strtolower($matches[0]));
                }
            }
            if (isset($primeiraPagina['thumbnail']['source'])) {
                $imagem_url = $primeiraPagina['thumbnail']['source'];
            }
        }

        return response()->json([
            'nome'       => $tituloCorrigido,
            'descricao'  => $descricao,
            'periodo'    => $periodo,
            'dieta'      => $dieta,
            'imagem_url' => $imagem_url,
            'wikipedia'  => "https://pt.wikipedia.org/wiki/" . urlencode(str_replace(' ', '_', $tituloCorrigido))
        ]);
    }
}
