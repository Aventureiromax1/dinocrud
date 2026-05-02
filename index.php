<?php
require_once 'db.php';

// Busca com filtro
$busca = trim($_GET['q'] ?? '');
$filtro = trim($_GET['tipo'] ?? '');

$sql = "SELECT * FROM dinossauros WHERE 1=1";
$params = [];

if ($busca !== '') {
    $sql .= " AND (nome LIKE ? OR periodo LIKE ? OR dieta LIKE ?)";
    $like = "%$busca%";
    $params = array_merge($params, [$like, $like, $like]);
}
if ($filtro !== '') {
    $sql .= " AND tipo_cadastro = ?";
    $params[] = $filtro;
}

$sql .= " ORDER BY criado_em DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$dinossauros = $stmt->fetchAll();

// Estatísticas
$stats = $pdo->query("SELECT
    COUNT(*) as total,
    SUM(tipo_cadastro='manual') as manuais,
    SUM(tipo_cadastro='automatico') as automaticos,
    COUNT(DISTINCT periodo) as periodos
FROM dinossauros")->fetch();

// Mensagem de feedback
$msg = $_GET['msg'] ?? '';
$msgType = $_GET['tipo_msg'] ?? 'success';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DinoCRUD – Catálogo de Dinossauros</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="page-wrapper">

    <!-- Navbar -->
    <nav class="navbar">
        <a href="index.php" class="navbar-brand">
            <span class="icon">🦕</span>
            DinoCRUD
        </a>
        <ul class="navbar-nav">
            <li><a href="index.php" class="active">📋 Catálogo</a></li>
            <li><a href="cadastrar.php">➕ Cadastrar</a></li>
        </ul>
    </nav>

    <div class="container">

        <!-- Cabeçalho -->
        <div class="page-header">
            <div>
                <h1>Catálogo de <span>Dinossauros</span></h1>
                <p>Gerencie o acervo completo de espécies registradas</p>
            </div>
            <a href="cadastrar.php" class="btn btn-primary btn-lg">
                ➕ Novo Dinossauro
            </a>
        </div>

        <!-- Feedback -->
        <?php if ($msg): ?>
        <div class="alert alert-<?= $msgType === 'erro' ? 'danger' : 'success' ?>">
            <?= $msgType === 'erro' ? '❌' : '✅' ?> <?= htmlspecialchars($msg) ?>
        </div>
        <?php endif; ?>

        <!-- Estatísticas -->
        <div class="stats-row">
            <div class="stat-card">
                <span class="num"><?= $stats['total'] ?></span>
                <span class="label">🦖 Total</span>
            </div>
            <div class="stat-card">
                <span class="num"><?= $stats['manuais'] ?></span>
                <span class="label">✏️ Manuais</span>
            </div>
            <div class="stat-card">
                <span class="num"><?= $stats['automaticos'] ?></span>
                <span class="label">🤖 Automáticos</span>
            </div>
            <div class="stat-card">
                <span class="num"><?= $stats['periodos'] ?></span>
                <span class="label">⏳ Períodos</span>
            </div>
        </div>

        <!-- Busca e filtros -->
        <form class="search-bar" method="get" action="index.php">
            <input
                type="text"
                name="q"
                placeholder="🔍  Buscar por nome, período, dieta…"
                value="<?= htmlspecialchars($busca) ?>"
            >
            <select name="tipo" style="background:var(--card);border:1px solid var(--border);color:var(--cream);padding:.65rem 1rem;border-radius:var(--radius);font-family:'DM Sans',sans-serif;font-size:.9rem;outline:none;cursor:pointer;">
                <option value="">Todos os tipos</option>
                <option value="manual"     <?= $filtro === 'manual'     ? 'selected' : '' ?>>✏️ Manual</option>
                <option value="automatico" <?= $filtro === 'automatico' ? 'selected' : '' ?>>🤖 Automático (Wikipedia)</option>
            </select>
            <button type="submit" class="btn btn-secondary">Filtrar</button>
            <?php if ($busca || $filtro): ?>
                <a href="index.php" class="btn btn-ghost">✕ Limpar</a>
            <?php endif; ?>
        </form>

        <!-- Grid de cards -->
        <?php if (empty($dinossauros)): ?>
        <div class="empty-state">
            <span class="icon">🦴</span>
            <h2>Nenhum dinossauro encontrado</h2>
            <p><?= $busca ? 'Tente outro termo de busca.' : 'Comece cadastrando o primeiro dinossauro!' ?></p>
            <a href="cadastrar.php" class="btn btn-primary">➕ Cadastrar agora</a>
        </div>
        <?php else: ?>
        <div class="dino-grid">
            <?php foreach ($dinossauros as $d): ?>
            <div class="dino-card">
                <!-- Badge -->
                <span class="dino-card-badge <?= $d['tipo_cadastro'] === 'automatico' ? 'badge-auto' : 'badge-manual' ?>">
                    <?= $d['tipo_cadastro'] === 'automatico' ? '🤖 Wikipedia' : '✏️ Manual' ?>
                </span>

                <!-- Imagem -->
                <?php if ($d['imagem_url']): ?>
                    <img
                        class="dino-card-img"
                        src="<?= htmlspecialchars($d['imagem_url']) ?>"
                        alt="<?= htmlspecialchars($d['nome']) ?>"
                        onerror="this.style.display='none';this.nextElementSibling.style.display='flex'"
                    >
                    <div class="dino-card-img-placeholder" style="display:none">🦕</div>
                <?php else: ?>
                    <div class="dino-card-img-placeholder">🦴</div>
                <?php endif; ?>

                <!-- Corpo -->
                <div class="dino-card-body">
                    <h3><?= htmlspecialchars($d['nome']) ?></h3>

                    <div class="dino-meta">
                        <?php if ($d['periodo']): ?>
                        <span class="dino-tag">⏳ <?= htmlspecialchars($d['periodo']) ?></span>
                        <?php endif; ?>
                        <?php if ($d['dieta']): ?>
                        <span class="dino-tag">🍖 <?= htmlspecialchars($d['dieta']) ?></span>
                        <?php endif; ?>
                        <?php if ($d['comprimento']): ?>
                        <span class="dino-tag">📏 <?= htmlspecialchars($d['comprimento']) ?></span>
                        <?php endif; ?>
                    </div>

                    <?php if ($d['descricao']): ?>
                    <p class="dino-card-desc"><?= htmlspecialchars($d['descricao']) ?></p>
                    <?php endif; ?>

                    <div class="dino-card-actions">
                        <a href="ver.php?id=<?= $d['id'] ?>"    class="btn btn-secondary btn-sm">👁 Ver</a>
                        <a href="editar.php?id=<?= $d['id'] ?>" class="btn btn-ghost btn-sm">✏️ Editar</a>
                        <a href="deletar.php?id=<?= $d['id'] ?>" class="btn btn-danger btn-sm" style="margin-left:auto">🗑️</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

    </div>

    <footer class="footer">
        DinoCRUD &copy; <?= date('Y') ?> — Desenvolvido com <span>❤️</span> e muitos fósseis
    </footer>
</div>
</body>
</html>
