<?php
header('Content-Type: application/json; charset=utf-8');

if (!isset($_GET['nome']) || empty(trim($_GET['nome']))) {
    echo json_encode(['erro' => 'Nome do dinossauro não informado.']);
    exit;
}

$nomeDigitado = trim($_GET['nome']);

$opcoesWiki = [
    "http" => [
        "method" => "GET",
        "header" => "User-Agent: DinoCRUD/1.0 (Projeto Local)\r\n"
    ],
    "ssl" => [
        "verify_peer" => false,
        "verify_peer_name" => false
    ]
];
$contextoWiki = stream_context_create($opcoesWiki);

// 1. PESQUISA E CORREÇÃO DO NOME
$urlBusca = "https://pt.wikipedia.org/w/api.php?action=query&list=search&srsearch=" . urlencode($nomeDigitado) . "&utf8=&format=json&srlimit=1";
$respostaBusca = @file_get_contents($urlBusca, false, $contextoWiki);

if (!$respostaBusca) {
    echo json_encode(['erro' => 'Erro de conexão com a Wikipedia.']);
    exit;
}

$dadosBusca = json_decode($respostaBusca, true);
if (empty($dadosBusca['query']['search'])) {
    echo json_encode(['erro' => 'Dinossauro não encontrado nem por aproximação.']);
    exit;
}

$tituloCorrigido = $dadosBusca['query']['search'][0]['title'];

// 2. BUSCA DE TEXTOS E IMAGEM DE BACKUP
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

        if (preg_match('/(Cretáceo|Jurássico|Triássico|Mesozoico)/i', $textoWiki, $matches)) {
            $periodo = $matches[0];
        }
        if (preg_match('/(carnívoro|herbívoro|onívoro)/i', $textoWiki, $matches)) {
            $dieta = ucfirst(strtolower($matches[0]));
        }
    }
    
    // Deixa a imagem principal (fóssil) como plano B
    if (isset($primeiraPagina['thumbnail']['source'])) {
        $imagem_url = $primeiraPagina['thumbnail']['source'];
    }
}

// 3. BUSCA DE IMAGEM ILUSTRATIVA (FILTRO ANTI-FÓSSIL)
$urlTodasImagens = "https://pt.wikipedia.org/w/api.php?action=query&prop=images&titles=" . urlencode($tituloCorrigido) . "&format=json&imlimit=50";
$respostaTodasImagens = @file_get_contents($urlTodasImagens, false, $contextoWiki);
$dadosTodasImagens = json_decode($respostaTodasImagens, true);

$imagemEscolhida = "";

if (isset($dadosTodasImagens['query']['pages'])) {
    $paginaImagens = reset($dadosTodasImagens['query']['pages']);
    
    if (isset($paginaImagens['images'])) {
        foreach ($paginaImagens['images'] as $img) {
            $tituloImg = strtolower($img['title']);
            
            // Pula arquivos que claramente não são a ilustração do animal vivo
            if (
                strpos($tituloImg, 'skeleton') !== false ||
                strpos($tituloImg, 'esqueleto') !== false ||
                strpos($tituloImg, 'skull') !== false ||
                strpos($tituloImg, 'crânio') !== false ||
                strpos($tituloImg, 'cranio') !== false ||
                strpos($tituloImg, 'fossil') !== false ||
                strpos($tituloImg, 'fóssil') !== false ||
                strpos($tituloImg, 'bone') !== false ||
                strpos($tituloImg, 'osso') !== false ||
                strpos($tituloImg, 'scale') !== false ||
                strpos($tituloImg, 'size') !== false ||
                strpos($tituloImg, 'map') !== false ||
                strpos($tituloImg, '.svg') !== false ||
                strpos($tituloImg, '.ogg') !== false
            ) {
                continue;
            }

            // Achou a primeira imagem que passou no filtro!
            $imagemEscolhida = $img['title'];
            break;
        }
    }
}

// Se achou uma ilustração melhor, pede o link direto dela para a Wiki
if (!empty($imagemEscolhida)) {
    $urlInfoImg = "https://pt.wikipedia.org/w/api.php?action=query&titles=" . urlencode($imagemEscolhida) . "&prop=imageinfo&iiprop=url&format=json";
    $respostaInfo = @file_get_contents($urlInfoImg, false, $contextoWiki);
    $dadosInfo = json_decode($respostaInfo, true);
    
    if (isset($dadosInfo['query']['pages'])) {
        $paginaInfo = reset($dadosInfo['query']['pages']);
        if (isset($paginaInfo['imageinfo'][0]['url'])) {
            $imagem_url = $paginaInfo['imageinfo'][0]['url']; // Substitui o fóssil pela ilustração
        }
    }
}

// 4. RETORNO
echo json_encode([
    'nome' => $tituloCorrigido,
    'descricao' => $descricao,
    'periodo' => $periodo,
    'dieta' => $dieta,
    'imagem_url' => $imagem_url,
    'wikipedia' => "https://pt.wikipedia.org/wiki/" . urlencode(str_replace(' ', '_', $tituloCorrigido))
]);
?>