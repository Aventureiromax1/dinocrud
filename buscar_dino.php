<?php
header('Content-Type: application/json; charset=utf-8');
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (!isset($_GET['nome']) || empty(trim($_GET['nome']))) {
    echo json_encode(['erro' => 'Nome do dinossauro não informado.']);
    exit;
}

$nomeDigitado = trim($_GET['nome']);

// Contexto para a Wikipedia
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

// ==========================================
// 1. PESQUISA E CORREÇÃO (WIKIPEDIA)
// ==========================================
$urlBusca = "https://pt.wikipedia.org/w/api.php?action=query&list=search&srsearch=" . urlencode($nomeDigitado) . "&utf8=&format=json&srlimit=1";
$respostaBusca = @file_get_contents($urlBusca, false, $contextoWiki);

if (!$respostaBusca) {
    echo json_encode(['erro' => 'Erro de conexão.']);
    exit;
}

$dadosBusca = json_decode($respostaBusca, true);
if (empty($dadosBusca['query']['search'])) {
    echo json_encode(['erro' => 'Dinossauro não encontrado.']);
    exit;
}

$tituloCorrigido = $dadosBusca['query']['search'][0]['title'];
$primeiroNomeEN = explode(' ', $tituloCorrigido)[0];

// ==========================================
// 2. TEXTOS DA WIKIPEDIA
// ==========================================
$urlWiki = "https://pt.wikipedia.org/w/api.php?action=query&prop=extracts|pageimages&exintro&titles=" . urlencode($tituloCorrigido) . "&format=json&explaintext=1&pithumbsize=1000";
$respostaWiki = @file_get_contents($urlWiki, false, $contextoWiki);
$dadosWiki = json_decode($respostaWiki, true);

$descricao = "";
$periodo = "";
$dieta = "";
$imagem_wikipedia = ""; 

if (isset($dadosWiki['query']['pages'])) {
    $primeiraPagina = reset($dadosWiki['query']['pages']);
    if (isset($primeiraPagina['extract'])) {
        $textoWiki = $primeiraPagina['extract'];
        $descricao = mb_substr($textoWiki, 0, 400) . "..."; 
        if (preg_match('/(Cretáceo|Jurássico|Triássico|Mesozoico)/i', $textoWiki, $matches)) $periodo = $matches[0];
        if (preg_match('/(carnívoro|herbívoro|onívoro)/i', $textoWiki, $matches)) $dieta = ucfirst(strtolower($matches[0]));
    }
    // Salva a imagem da Wikipedia
    if (isset($primeiraPagina['thumbnail']['source'])) {
        $imagem_wikipedia = $primeiraPagina['thumbnail']['source'];
    }
}

// ==========================================
// 3. TENTATIVA NO PEXELS (PLANO A)
// ==========================================
$imagem_url = "";
$apiKeyPexels = "q35L1VuNrExNsssvpeSJ4I9R9dOpUz7Gix735gjXKOM7vbwBFWgq4Q8G"; 

if ($apiKeyPexels !== "q35L1VuNrExNsssvpeSJ4I9R9dOpUz7Gix735gjXKOM7vbwBFWgq4Q8G" && !empty(trim($apiKeyPexels))) {
    $urlPexels = "https://api.pexels.com/v1/search?query=" . urlencode($primeiroNomeEN . " dinosaur") . "&per_page=1";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $urlPexels);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: $apiKeyPexels",
        "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/110.0.0.0 Safari/537.36"
    ]);
    
    $respostaPexels = curl_exec($ch);
    curl_close($ch);
    
    if ($respostaPexels) {
        $dadosPexels = json_decode($respostaPexels, true);
        if (!empty($dadosPexels['photos'])) {
            $imagem_url = $dadosPexels['photos'][0]['src']['large']; 
        }
    }
}

// ==========================================
// 4. ATIVA O FALLBACK SE O PEXELS FALHAR
// ==========================================
if (empty($imagem_url)) {
    // Se o Pexels não tinha a imagem, usa a da Wiki
    $imagem_url = $imagem_wikipedia;
}

// ==========================================
// 5. RETORNO PARA O FRONT-END
// ==========================================
echo json_encode([
    'nome' => $tituloCorrigido,
    'descricao' => $descricao,
    'periodo' => $periodo,
    'dieta' => $dieta,
    'imagem_url' => $imagem_url,
    'wikipedia' => "https://pt.wikipedia.org/wiki/" . urlencode(str_replace(' ', '_', $tituloCorrigido))
]);
?>