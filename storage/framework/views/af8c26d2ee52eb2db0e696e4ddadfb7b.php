<?php $__env->startSection('titulo', 'Acervo de Dinossauros – DinoCRUD'); ?>

<?php $__env->startSection('conteudo'); ?>
<div class="row">
    <div class="col s12">
        <div class="center-align" style="margin-bottom: 30px;">
            <h3 class="amber-text text-lighten-2" style="font-family:'Playfair Display',serif; font-weight:bold;">
                <span style="font-size:2.8rem">🦕</span> Acervo Paleontológico
            </h3>
            <p class="grey-text text-lighten-1">Explore as criaturas do período Mesozoico registradas no catálogo</p>
        </div>

        <!-- Busca e Filtros -->
        <div class="row" style="display:flex; justify-content:center; margin-bottom:30px;">
            <div class="col s12 m8">
                <form method="GET" action="<?php echo e(route('home')); ?>" style="display:flex; gap:10px;">
                    <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="🔍  Buscar por nome, período, dieta..." style="color:#fff; border-bottom:1px solid #e0a96d;">
                    <button type="submit" class="btn waves-effect waves-light amber darken-3">Buscar</button>
                    <?php if(request('q')): ?>
                        <a href="<?php echo e(route('home')); ?>" class="btn-flat grey-text">Limpar</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- Grid de Dinossauros -->
        <div class="row">
            <?php $__empty_1 = true; $__currentLoopData = $dinossauros; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dino): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="col s12 m6 l4">
                <div class="card black z-depth-3 hoverable" style="border: 1px solid #333; border-radius: 12px; overflow: hidden; height: 100%; display: flex; flex-direction: column;">
                    <div class="card-image" style="height: 200px; background: #1a1a1a; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                        <?php if($dino->imagem_url): ?>
                            <img src="<?php echo e($dino->imagem_url); ?>" alt="<?php echo e($dino->nome); ?>" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                            <span style="font-size:4rem;display:none;">🦕</span>
                        <?php else: ?>
                            <span style="font-size:4rem">🦴</span>
                        <?php endif; ?>
                        <span class="card-title amber-text text-lighten-3" style="background: rgba(0,0,0,0.7); width: 100%; padding: 8px 15px; font-weight: bold; font-size: 1.15rem;">
                            <?php echo e($dino->nome); ?>

                        </span>
                    </div>

                    <div class="card-content white-text" style="flex: 1; padding: 15px;">
                        <div style="margin-bottom: 10px; display:flex; flex-wrap:wrap; gap:5px;">
                            <?php if($dino->periodo): ?>
                                <span class="chip grey darken-3 amber-text text-lighten-2" style="font-size:0.8rem">⏳ <?php echo e($dino->periodo); ?></span>
                            <?php endif; ?>
                            <?php if($dino->dieta): ?>
                                <span class="chip grey darken-3 red-text text-lighten-3" style="font-size:0.8rem">🍖 <?php echo e($dino->dieta); ?></span>
                            <?php endif; ?>
                            <?php if($dino->comprimento): ?>
                                <span class="chip grey darken-3 blue-text text-lighten-3" style="font-size:0.8rem">📏 <?php echo e($dino->comprimento); ?></span>
                            <?php endif; ?>
                        </div>

                        <?php if($dino->descricao): ?>
                            <p class="grey-text text-lighten-1" style="font-size: 0.9rem; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                <?php echo e($dino->descricao); ?>

                            </p>
                        <?php endif; ?>
                    </div>

                    <div class="card-action center-align" style="border-top: 1px solid #222; background: #0e0e0e;">
                        <a href="<?php echo e(route('admin.dinossauros.editar', $dino->id)); ?>" class="amber-text text-lighten-2">✏️ Editar</a>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col s12 center-align" style="padding: 60px 0;">
                <span style="font-size: 4rem;">🦴</span>
                <h5 class="grey-text">Nenhum dinossauro catalogado.</h5>
                <a href="<?php echo e(route('dinossauro.adicionar_publico')); ?>" class="btn waves-effect waves-light amber darken-3" style="margin-top: 15px;">
                    ➕ Cadastrar o Primeiro
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.site', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/aventureiromax/dinocrud/resources/views/view_dinossauros.blade.php ENDPATH**/ ?>