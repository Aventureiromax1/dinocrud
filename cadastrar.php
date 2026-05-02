<?php
require_once 'db.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome        = trim($_POST['nome']        ?? '');
    $periodo     = trim($_POST['periodo']     ?? '');
    $dieta       = trim($_POST['dieta']       ?? '');
    $comprimento = trim($_POST['comprimento'] ?? '');
    $peso        = trim($_POST['peso']        ?? '');
    $descricao   = trim($_POST['descricao']   ?? '');
    $imagem_url  = trim($_POST['imagem_url']  ?? '');
    $tipo        = in_array($_POST['tipo_cadastro'] ?? '', ['manual', 'automatico'])
                   ? $_POST['tipo_cadastro']
                   : 'manual';

    if ($nome === '') $errors[] = 'O nome do dinossauro é obrigatório.';

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO dinossauros
            (nome, periodo, dieta, comprimento, peso, descricao, imagem_url, tipo_cadastro)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nome, $periodo, $dieta, $comprimento, $peso, $descricao, $imagem_url, $tipo]);
        $novoId = $pdo->lastInsertId();
        header("Location: index.php?msg=Dinossauro+'" . urlencode($nome) . "'+cadastrado+com+sucesso!");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Dinossauro – DinoCRUD</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="page-wrapper">

    <nav class="navbar">
        <a href="index.php" class="navbar-brand"><span class="icon">🦕</span> DinoCRUD</a>
        <ul class="navbar-nav">
            <li><a href="index.php">📋 Catálogo</a></li>
            <li><a href="cadastrar.php" class="active">➕ Cadastrar</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="page-header">
            <div>
                <h1>Cadastrar <span>Dinossauro</span></h1>
                <p>Preencha manualmente ou use o preenchimento automático via Wikipedia</p>
            </div>
            <a href="index.php" class="btn btn-secondary">← Voltar</a>
        </div>

        <?php foreach ($errors as $e): ?>
        <div class="alert alert-danger">❌ <?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>

        <!-- Painel de Preenchimento Automático -->
        <div class="autofill-panel">
            <h3>🤖 Preenchimento Automático (Wikipedia)</h3>
            <p style="color:var(--muted);font-size:.85rem;margin-bottom:.85rem;">
                Digite o nome do dinossauro em inglês ou português e clique em Buscar para preencher os campos automaticamente.
            </p>
            <div class="autofill-row">
                <!-- Adicionado o list="dicas-dinos" aqui -->
                <input
                    type="text"
                    id="autofill-input"
                    list="dicas-dinos"
                    placeholder="Ex: Tyrannosaurus rex, Triceratops, Velociraptor…"
                    onkeydown="if(event.key==='Enter'){event.preventDefault();buscarDino()}"
                >
                
                <!-- Lista de dicas nativa do HTML -->
                <datalist id="dicas-dinos">
                    <option value="Tiranossauro">
                    <option value="Triceratops">
                    <option value="Velociraptor">
                    <option value="Estegossauro">
                    <option value="Braquiossauro">
                    <option value="Espinossauro">
                    <option value="Pterodáctilo">
                </datalist>

                <button type="button" class="btn btn-primary" onclick="buscarDino()" id="btn-buscar">
                    🔍 Buscar
                </button>
                <button type="button" class="btn btn-ghost" onclick="limparForm()">
                    ✕ Limpar
                </button>
            </div>
            <div class="autofill-status" id="autofill-status"></div>
        </div>

        <!-- Formulário -->
        <div class="form-card">
            <form method="post" action="cadastrar.php" id="form-dino">
                <input type="hidden" name="tipo_cadastro" id="tipo_cadastro" value="manual">

                <div class="form-section-title">🦴 Informações Básicas</div>

                <div class="form-grid">
                    <div class="form-group full">
                        <label for="nome">Nome do Dinossauro *</label>
                        <input
                            type="text"
                            id="nome"
                            name="nome"
                            required
                            placeholder="Ex: Tyrannosaurus rex"
                            value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>"
                        >
                    </div>

                    <div class="form-group">
                        <label for="periodo">Período Geológico</label>
                        <select id="periodo" name="periodo">
                            <option value="">-- Selecione --</option>
                            <?php
                            $periodos = ['Triássico', 'Jurássico', 'Cretáceo', 'Permiano', 'Devoniano', 'Outro'];
                            $selPeriodo = $_POST['periodo'] ?? '';
                            foreach ($periodos as $p): ?>
                            <option value="<?= $p ?>" <?= $selPeriodo === $p ? 'selected' : '' ?>><?= $p ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="dieta">Dieta</label>
                        <select id="dieta" name="dieta">
                            <option value="">-- Selecione --</option>
                            <?php foreach (['Carnívoro','Herbívoro','Onívoro','Piscívoro'] as $dt): ?>
                            <option value="<?= $dt ?>" <?= ($_POST['dieta'] ?? '') === $dt ? 'selected' : '' ?>><?= $dt ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="comprimento">Comprimento</label>
                        <input
                            type="text"
                            id="comprimento"
                            name="comprimento"
                            placeholder="Ex: 12 metros"
                            value="<?= htmlspecialchars($_POST['comprimento'] ?? '') ?>"
                        >
                    </div>

                    <div class="form-group">
                        <label for="peso">Peso</label>
                        <input
                            type="text"
                            id="peso"
                            name="peso"
                            placeholder="Ex: 7 toneladas"
                            value="<?= htmlspecialchars($_POST['peso'] ?? '') ?>"
                        >
                    </div>

                    <div class="form-group full">
                        <label for="descricao">Descrição</label>
                        <textarea
                            id="descricao"
                            name="descricao"
                            placeholder="Descreva o dinossauro, suas características, habitat, comportamento…"
                            rows="5"
                        ><?= htmlspecialchars($_POST['descricao'] ?? '') ?></textarea>
                    </div>
                </div>

                <div class="form-section-title">🖼️ Imagem</div>

                <div class="form-group">
                    <label for="imagem_url">URL da Imagem</label>
                    <input
                        type="url"
                        id="imagem_url"
                        name="imagem_url"
                        placeholder="https://upload.wikimedia.org/…"
                        value="<?= htmlspecialchars($_POST['imagem_url'] ?? '') ?>"
                        oninput="previewImagem(this.value)"
                    >
                    <span class="form-hint">Cole o link direto da imagem. Será preenchido automaticamente ao usar a busca.</span>
                    <div class="img-preview-wrap">
                        <img id="img-preview" class="img-preview" src="" alt="Preview">
                    </div>
                </div>

                <div class="form-actions">
                    <a href="index.php" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-success btn-lg">💾 Salvar Dinossauro</button>
                </div>
            </form>
        </div>
    </div>

    <footer class="footer">DinoCRUD &copy; <?= date('Y') ?> — <span>🦖</span></footer>
</div>

<script>
async function buscarDino() {
    const input  = document.getElementById('autofill-input');
    const status = document.getElementById('autofill-status');
    const btn    = document.getElementById('btn-buscar');
    const nome   = input.value.trim();

    if (!nome) { input.focus(); return; }

    status.innerHTML = '<span class="spinner"></span> Buscando na Wikipedia…';
    btn.disabled = true;

    try {
        const res  = await fetch('buscar_dino.php?nome=' + encodeURIComponent(nome));
        const data = await res.json();

        if (data.erro) {
            status.innerHTML = '❌ ' + data.erro;
            btn.disabled = false;
            return;
        }

        // Preenche os campos
        if (data.nome)       document.getElementById('nome').value        = data.nome;
        if (data.descricao)  document.getElementById('descricao').value   = data.descricao;
        if (data.imagem_url) {
            document.getElementById('imagem_url').value = data.imagem_url;
            previewImagem(data.imagem_url);
        }
        if (data.periodo)    preencherSelect('periodo', data.periodo);
        if (data.dieta)      preencherSelect('dieta', data.dieta);

        // Marca como automático
        document.getElementById('tipo_cadastro').value = 'automatico';

        const wikiLink = data.wikipedia
            ? ` — <a href="${data.wikipedia}" target="_blank" style="color:var(--gold-light)">Ver na Wikipedia ↗</a>`
            : '';
        status.innerHTML = '✅ Dados preenchidos automaticamente!' + wikiLink;

    } catch (e) {
        status.innerHTML = '❌ Erro de conexão. Verifique sua internet.';
    }

    btn.disabled = false;
}

function preencherSelect(id, valor) {
    const sel = document.getElementById(id);
    for (let opt of sel.options) {
        if (opt.value.toLowerCase() === valor.toLowerCase() ||
            opt.value.toLowerCase().includes(valor.toLowerCase())) {
            sel.value = opt.value;
            return;
        }
    }
    sel.value = valor;
}

function previewImagem(url) {
    const img = document.getElementById('img-preview');
    if (!url) { img.classList.remove('visible'); return; }
    img.src = url;
    img.classList.add('visible');
    img.onerror = () => img.classList.remove('visible');
}

function limparForm() {
    document.getElementById('form-dino').reset();
    document.getElementById('autofill-input').value = '';
    document.getElementById('autofill-status').innerHTML = '';
    document.getElementById('tipo_cadastro').value = 'manual';
    document.getElementById('img-preview').classList.remove('visible');
}

window.addEventListener('load', () => {
    const url = document.getElementById('imagem_url').value;
    if (url) previewImagem(url);
});
</script>
</body>
</html>