<?php
require_once 'db.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

$dino = $pdo->prepare("SELECT * FROM dinossauros WHERE id = ?");
$dino->execute([$id]);
$dino = $dino->fetch();
if (!$dino) { header('Location: index.php?msg=Dinossauro+não+encontrado&tipo_msg=erro'); exit; }

$errors = [];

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
                   : $dino['tipo_cadastro'];

    if ($nome === '') $errors[] = 'O nome do dinossauro é obrigatório.';

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE dinossauros SET
            nome=?, periodo=?, dieta=?, comprimento=?, peso=?,
            descricao=?, imagem_url=?, tipo_cadastro=?
            WHERE id=?");
        $stmt->execute([$nome, $periodo, $dieta, $comprimento, $peso,
                        $descricao, $imagem_url, $tipo, $id]);
        header("Location: index.php?msg=Dinossauro+'" . urlencode($nome) . "'+atualizado+com+sucesso!");
        exit;
    }

    // Atualiza os dados do formulário com os valores enviados (mesmo que haja erros)
    $dino = array_merge($dino, compact('nome','periodo','dieta','comprimento','peso','descricao','imagem_url'));
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar: <?= htmlspecialchars($dino['nome']) ?> – DinoCRUD</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="page-wrapper">

    <nav class="navbar">
        <a href="index.php" class="navbar-brand"><span class="icon">🦕</span> DinoCRUD</a>
        <ul class="navbar-nav">
            <li><a href="index.php">📋 Catálogo</a></li>
            <li><a href="cadastrar.php">➕ Cadastrar</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="page-header">
            <div>
                <h1>Editar <span><?= htmlspecialchars($dino['nome']) ?></span></h1>
                <p>Atualize as informações do dinossauro ou recarregue via Wikipedia</p>
            </div>
            <div style="display:flex;gap:.5rem">
                <a href="ver.php?id=<?= $id ?>" class="btn btn-secondary">👁 Ver</a>
                <a href="index.php" class="btn btn-secondary">← Voltar</a>
            </div>
        </div>

        <?php foreach ($errors as $e): ?>
        <div class="alert alert-danger">❌ <?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>

        <!-- Painel de Recarregamento Automático -->
        <div class="autofill-panel">
            <h3>🤖 Recarregar dados da Wikipedia</h3>
            <p style="color:var(--muted);font-size:.85rem;margin-bottom:.85rem;">
                Digite um nome para buscar e sobrescrever os campos com novos dados da Wikipedia.
            </p>
            <div class="autofill-row">
                <input
                    type="text"
                    id="autofill-input"
                    placeholder="Ex: Stegosaurus, Brachiosaurus…"
                    value="<?= htmlspecialchars($dino['nome']) ?>"
                    onkeydown="if(event.key==='Enter'){event.preventDefault();buscarDino()}"
                >
                <button type="button" class="btn btn-primary" onclick="buscarDino()" id="btn-buscar">
                    🔍 Recarregar
                </button>
            </div>
            <div class="autofill-status" id="autofill-status"></div>
        </div>

        <div class="form-card">
            <form method="post" action="editar.php?id=<?= $id ?>" id="form-dino">
                <input type="hidden" name="tipo_cadastro" id="tipo_cadastro" value="<?= $dino['tipo_cadastro'] ?>">

                <div class="form-section-title">🦴 Informações Básicas</div>

                <div class="form-grid">
                    <div class="form-group full">
                        <label for="nome">Nome do Dinossauro *</label>
                        <input type="text" id="nome" name="nome" required
                               value="<?= htmlspecialchars($dino['nome']) ?>">
                    </div>

                    <div class="form-group">
                        <label for="periodo">Período Geológico</label>
                        <select id="periodo" name="periodo">
                            <option value="">-- Selecione --</option>
                            <?php foreach (['Triássico','Jurássico','Cretáceo','Permiano','Devoniano','Outro'] as $p): ?>
                            <option value="<?= $p ?>" <?= $dino['periodo'] === $p ? 'selected' : '' ?>><?= $p ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="dieta">Dieta</label>
                        <select id="dieta" name="dieta">
                            <option value="">-- Selecione --</option>
                            <?php foreach (['Carnívoro','Herbívoro','Onívoro','Piscívoro'] as $dt): ?>
                            <option value="<?= $dt ?>" <?= $dino['dieta'] === $dt ? 'selected' : '' ?>><?= $dt ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="comprimento">Comprimento</label>
                        <input type="text" id="comprimento" name="comprimento"
                               placeholder="Ex: 12 metros"
                               value="<?= htmlspecialchars($dino['comprimento'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label for="peso">Peso</label>
                        <input type="text" id="peso" name="peso"
                               placeholder="Ex: 7 toneladas"
                               value="<?= htmlspecialchars($dino['peso'] ?? '') ?>">
                    </div>

                    <div class="form-group full">
                        <label for="descricao">Descrição</label>
                        <textarea id="descricao" name="descricao" rows="5"
                                  placeholder="Descrição do dinossauro…"><?= htmlspecialchars($dino['descricao'] ?? '') ?></textarea>
                    </div>
                </div>

                <div class="form-section-title">🖼️ Imagem</div>

                <div class="form-group">
                    <label for="imagem_url">URL da Imagem</label>
                    <input type="url" id="imagem_url" name="imagem_url"
                           placeholder="https://…"
                           value="<?= htmlspecialchars($dino['imagem_url'] ?? '') ?>"
                           oninput="previewImagem(this.value)">
                    <div class="img-preview-wrap">
                        <img id="img-preview" class="img-preview
                        <?= $dino['imagem_url'] ? 'visible' : '' ?>"
                             src="<?= htmlspecialchars($dino['imagem_url'] ?? '') ?>" alt="Preview">
                    </div>
                </div>

                <div class="form-actions">
                    <a href="deletar.php?id=<?= $id ?>" class="btn btn-danger" style="margin-right:auto">🗑️ Excluir</a>
                    <a href="index.php" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-success btn-lg">💾 Salvar Alterações</button>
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
        if (data.erro) { status.innerHTML = '❌ ' + data.erro; btn.disabled = false; return; }

        if (data.nome)       document.getElementById('nome').value      = data.nome;
        if (data.descricao)  document.getElementById('descricao').value = data.descricao;
        if (data.imagem_url) { document.getElementById('imagem_url').value = data.imagem_url; previewImagem(data.imagem_url); }
        if (data.periodo)    preencherSelect('periodo', data.periodo);
        if (data.dieta)      preencherSelect('dieta', data.dieta);
        document.getElementById('tipo_cadastro').value = 'automatico';

        const wikiLink = data.wikipedia ? ` — <a href="${data.wikipedia}" target="_blank" style="color:var(--gold-light)">Wikipedia ↗</a>` : '';
        status.innerHTML = '✅ Campos atualizados com dados da Wikipedia!' + wikiLink;
    } catch(e) {
        status.innerHTML = '❌ Erro de conexão.';
    }
    btn.disabled = false;
}

function preencherSelect(id, valor) {
    const sel = document.getElementById(id);
    for (let opt of sel.options) {
        if (opt.value.toLowerCase() === valor.toLowerCase() || opt.value.toLowerCase().includes(valor.toLowerCase())) {
            sel.value = opt.value; return;
        }
    }
}

function previewImagem(url) {
    const img = document.getElementById('img-preview');
    if (!url) { img.classList.remove('visible'); return; }
    img.src = url;
    img.classList.add('visible');
    img.onerror = () => img.classList.remove('visible');
}
</script>
</body>
</html>
