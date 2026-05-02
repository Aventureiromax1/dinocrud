<?php
require_once 'db.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM dinossauros WHERE id = ?");
$stmt->execute([$id]);
$dino = $stmt->fetch();
if (!$dino) { header('Location: index.php?msg=Dinossauro+não+encontrado&tipo_msg=erro'); exit; }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($dino['nome']) ?> – DinoCRUD</title>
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
                <h1><span><?= htmlspecialchars($dino['nome']) ?></span></h1>
                <p>Detalhes do dinossauro cadastrado em <?= date('d/m/Y', strtotime($dino['criado_em'])) ?></p>
            </div>
            <a href="index.php" class="btn btn-secondary">← Voltar</a>
        </div>

        <div class="detail-card">
            <!-- Imagem -->
            <div class="detail-img-wrap">
                <?php if ($dino['imagem_url']): ?>
                    <img
                        src="<?= htmlspecialchars($dino['imagem_url']) ?>"
                        alt="<?= htmlspecialchars($dino['nome']) ?>"
                        onerror="this.parentElement.innerHTML='<span style=\'font-size:6rem\'>🦕</span>'"
                    >
                <?php else: ?>
                    <span style="font-size:6rem">🦴</span>
                <?php endif; ?>
            </div>

            <!-- Corpo -->
            <div class="detail-body">
                <!-- Badge de tipo -->
                <div style="margin-bottom:1rem">
                    <span class="dino-card-badge <?= $dino['tipo_cadastro'] === 'automatico' ? 'badge-auto' : 'badge-manual' ?>" style="position:static;display:inline-flex">
                        <?= $dino['tipo_cadastro'] === 'automatico' ? '🤖 Wikipedia' : '✏️ Manual' ?>
                    </span>
                </div>

                <h1><?= htmlspecialchars($dino['nome']) ?></h1>

                <!-- Metadados -->
                <div class="detail-meta">
                    <?php if ($dino['periodo']): ?>
                    <div class="detail-meta-item">
                        <span class="k">⏳ Período</span>
                        <span class="v"><?= htmlspecialchars($dino['periodo']) ?></span>
                    </div>
                    <?php endif; ?>

                    <?php if ($dino['dieta']): ?>
                    <div class="detail-meta-item">
                        <span class="k">🍖 Dieta</span>
                        <span class="v"><?= htmlspecialchars($dino['dieta']) ?></span>
                    </div>
                    <?php endif; ?>

                    <?php if ($dino['comprimento']): ?>
                    <div class="detail-meta-item">
                        <span class="k">📏 Comprimento</span>
                        <span class="v"><?= htmlspecialchars($dino['comprimento']) ?></span>
                    </div>
                    <?php endif; ?>

                    <?php if ($dino['peso']): ?>
                    <div class="detail-meta-item">
                        <span class="k">⚖️ Peso</span>
                        <span class="v"><?= htmlspecialchars($dino['peso']) ?></span>
                    </div>
                    <?php endif; ?>

                    <div class="detail-meta-item">
                        <span class="k">🆔 ID</span>
                        <span class="v">#<?= $dino['id'] ?></span>
                    </div>

                    <div class="detail-meta-item">
                        <span class="k">📅 Cadastrado</span>
                        <span class="v"><?= date('d/m/Y H:i', strtotime($dino['criado_em'])) ?></span>
                    </div>
                </div>

                <!-- Descrição -->
                <?php if ($dino['descricao']): ?>
                <p class="detail-desc"><?= nl2br(htmlspecialchars($dino['descricao'])) ?></p>
                <?php endif; ?>

                <!-- Ações -->
                <div class="detail-actions">
                    <a href="editar.php?id=<?= $dino['id'] ?>"   class="btn btn-primary">✏️ Editar</a>
                    <a href="deletar.php?id=<?= $dino['id'] ?>"  class="btn btn-danger">🗑️ Excluir</a>
                    <a href="index.php" class="btn btn-secondary" style="margin-left:auto">← Voltar ao Catálogo</a>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer">DinoCRUD &copy; <?= date('Y') ?> — <span>🦖</span></footer>
</div>
</body>
</html>
