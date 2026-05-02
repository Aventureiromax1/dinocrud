<?php
// =============================================
//  BUSCA DADOS DO DINOSSAURO NA WIKIPEDIA
//  Endpoint: buscar_dino.php?nome=Tyrannosaurus
// =============================================
header('Content-Type: application/json; charset=utf-8');

$nome = trim($_GET['nome'] ?? '');
if (empty($nome)) {
    echo json_encode(['erro' => 'Nome não informado.']);
    exit;
}

$nomeEncoded = urlencode($nome);
$ctx = stream_context_create([
    'http' => [
        'timeout' => 10,
        'header'  => "User-Agent: DinoApp-CRUD/1.0 (educational project)\r\n",
    ]
]);

/**
 * Tenta buscar na Wikipedia (PT → EN → Wikidata)
 */
function buscarWikipedia(string $nomeEncoded, string $lang, $ctx): ?array {
    $url    = "https://{$lang}.wikipedia.org/api/rest_v1/page/summary/{$nomeEncoded}";
    $result = @file_get_contents($url, false, $ctx);
    if (!$result) return null;
    $data   = json_decode($result, true);
    if (!isset($data['title']) || ($data['type'] ?? '') === 'disambiguation') return null;
    return $data;
}

$data = buscarWikipedia($nomeEncoded, 'pt', $ctx)
     ?? buscarWikipedia($nomeEncoded, 'en', $ctx);

if (!$data) {
    // Tenta busca genérica via API de busca da Wikipedia
    $searchUrl = "https://en.wikipedia.org/w/api.php?action=query&list=search&srsearch=" . $nomeEncoded . "+dinosaur&format=json&srlimit=1";
    $searchRes = @file_get_contents($searchUrl, false, $ctx);
    if ($searchRes) {
        $searchData = json_decode($searchRes, true);
        $firstResult = $searchData['query']['search'][0]['title'] ?? null;
        if ($firstResult) {
            $data = buscarWikipedia(urlencode($firstResult), 'en', $ctx);
        }
    }
}

if (!$data) {
    echo json_encode(['erro' => 'Dinossauro não encontrado na Wikipedia. Tente outro nome ou preencha manualmente.']);
    exit;
}

// =============================================
//  Extrai campos relevantes da resposta
// =============================================
$descricao   = $data['extract'] ?? '';
$imagem      = $data['thumbnail']['source'] ?? '';

// Tenta pegar imagem em alta resolução via API de imagem
if (!empty($data['originalimage']['source'])) {
    $imagem = $data['originalimage']['source'];
}

// Heurística para extrair período geológico do texto
$periodo = '';
$periodos = [
    'Cretáceo' => ['Cretaceous', 'Cretáceo', 'Cretaceo'],
    'Jurássico' => ['Jurassic', 'Jurássico', 'Jurassico'],
    'Triássico' => ['Triassic', 'Triássico', 'Triassico'],
    'Permiano'  => ['Permian', 'Permiano'],
    'Devoniano' => ['Devonian', 'Devoniano'],
];
foreach ($periodos as $ptNome => $keywords) {
    foreach ($keywords as $kw) {
        if (stripos($descricao, $kw) !== false) {
            $periodo = $ptNome;
            break 2;
        }
    }
}

// Heurística para extrair dieta
$dieta = '';
if (preg_match('/carnívoro|carnivore|meat.eating/i', $descricao)) $dieta = 'Carnívoro';
elseif (preg_match('/herbívoro|herbivore|plant.eating/i', $descricao)) $dieta = 'Herbívoro';
elseif (preg_match('/onívoro|omnivore/i', $descricao)) $dieta = 'Onívoro';
elseif (preg_match('/piscívoro|piscivore|fish.eating/i', $descricao)) $dieta = 'Piscívoro';

echo json_encode([
    'nome'       => $data['title'] ?? $nome,
    'descricao'  => mb_substr($descricao, 0, 800),
    'imagem_url' => $imagem,
    'periodo'    => $periodo,
    'dieta'      => $dieta,
    'wikipedia'  => $data['content_urls']['desktop']['page'] ?? '',
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
