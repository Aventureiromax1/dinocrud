<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('titulo', 'DinoCRUD – Acervo Jurássico'); ?></title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
</head>
<body class="grey darken-4">

    <nav class="black" style="border-bottom: 2px solid #e0a96d;">
        <div class="nav-wrapper container">
            <a href="<?php echo e(route('home')); ?>" class="brand-logo dino-title" style="display:flex;align-items:center;gap:8px;font-family:'Playfair Display',serif;color:#f5deb3;font-weight:bold;">
                <span style="font-size:1.8rem">🦕</span> DinoCRUD
            </a>
            <ul id="nav-mobile" class="right hide-on-med-and-down" style="display: flex; align-items: center;">
                <li><a href="<?php echo e(route('home')); ?>" class="amber-text text-lighten-4">📋 Acervo Público</a></li>
                <li><a href="<?php echo e(route('dinossauro.adicionar_publico')); ?>" class="amber-text text-lighten-4">➕ Registrar</a></li>
                <li><a href="<?php echo e(route('admin.dinossauros')); ?>" class="amber-text text-accent-2" style="font-weight:600"><i class="material-icons left">dashboard</i> Painel Admin</a></li>
                <?php if(auth()->check()): ?>
                    <li>
                        <span class="grey-text text-lighten-2" style="margin: 0 10px; font-size: 0.9rem;">
                            👤 <?php echo e(auth()->user()->name); ?>

                        </span>
                    </li>
                    <li>
                        <a href="<?php echo e(route('logout')); ?>" class="red-text text-lighten-3" style="font-size: 0.9rem;" title="Encerrar Sessão">
                            <i class="material-icons left" style="margin-right: 4px;">exit_to_app</i> Sair
                        </a>
                    </li>
                <?php else: ?>
                    <li>
                        <a href="<?php echo e(route('login')); ?>" class="btn amber darken-3 waves-effect waves-light" style="border-radius: 20px; font-size: 0.85rem; margin-left: 10px; height: 36px; line-height: 36px;">
                            <i class="material-icons left" style="margin-right: 4px; line-height: 36px;">account_circle</i> Entrar
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <main class="container" style="margin-top: 40px; min-height: 75vh;">
<?php /**PATH /Users/aventureiromax/dinocrud/resources/views/layout/_cabecalho.blade.php ENDPATH**/ ?>