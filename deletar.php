<?php
require_once 'db.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM dinossauros WHERE id = ?");
$stmt->execute([$id]);
$dino = $stmt->fetch();
if (!$dino) { header('Location: index.php?msg=Dinossauro+não+encontrado&tipo_msg=erro'); exit; }

// Processa exclusão após confirmação
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['confirmar'] ?? '') === 'sim') {
    $nome = $dino['nome'];
    $pdo->prepare("DELETE FROM dinossauros WHERE id = ?")->execute([$id]);
    header("Location: index.php?msg=Dinossauro+'" . urlencode($nome) . "'+excluído+com+sucesso.&tipo_msg=success");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excluir: <?= htmlspecialchars($dino['nome']) ?> – DinoCRUD</title>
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

    <div class="container" style="display:flex;align-items:center;justify-content:center;min-height:70vh">
        <div class="confirm-card">
            <!-- Preview da imagem -->
            <?php if ($dino['imagem_url']): ?>
            <img src="<?= htmlspecialchars($dino['imagem_url']) ?>"
                 alt="<?= htmlspecialchars($dino['nome']) ?>"
                 style="width:100%;height:160px;object-fit:cover;border-radius:10px;margin-bottom:1.25rem;border:1px solid var(--border)"
                 onerror="this.style.display='none'">
            <?php else: ?>
            <div class="dino-icon">🦴</div>
            <?php endif; ?>

            <h2>Excluir dinossauro?</h2>
            <p>
                Você está prestes a excluir permanentemente<br>
                <strong>«<?= htmlspecialchars($dino['nome']) ?>»</strong>.
                <br><br>
                <span style="color:var(--danger);font-size:.85rem">⚠️ Esta ação não pode ser desfeita.</span>
            </p>

            <div style="display:flex;gap:.75rem;justify-content:center;flex-wrap:wrap">
                <a href="index.php" class="btn btn-secondary btn-lg">← Cancelar</a>
                <form method="post" action="deletar.php?id=<?= $id ?>" style="display:inline">
                    <input type="hidden" name="confirmar" value="sim">
                    <button type="submit" class="btn btn-danger btn-lg">
                        🗑️ Sim, Excluir
                    </button>
                </form>
            </div>

            <div style="margin-top:1.25rem">
                <a href="editar.php?id=<?= $id ?>" class="btn btn-ghost" style="font-size:.8rem">
                    ✏️ Editar em vez de excluir
                </a>
            </div>
        </div>
    </div>

    <footer class="footer">DinoCRUD &copy; <?= date('Y') ?> — <span>🦖</span></footer>
</div>
</body>
</html>
