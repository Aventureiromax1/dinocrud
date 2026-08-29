<?php $__env->startSection('titulo', 'Painel de Controle – DinoCRUD'); ?>

<?php $__env->startSection('conteudo'); ?>
<div class="row">
    <div class="col s12">
        <div class="card black-card z-depth-5" style="margin-top: 20px; border: 1px solid #444; border-radius: 12px; background: #121212;">
            <div class="card-content white-text">
                <h4 class="center-align amber-text text-lighten-2" style="font-family:'Playfair Display',serif; font-weight: bold; margin-bottom: 25px;">
                    <span style="font-size:2.2rem">🦖</span> Gerenciador de Dinossauros (Admin)
                </h4>

                <?php if(session('msg')): ?>
                <div class="card-panel green darken-4 white-text" style="padding: 10px 15px; border-radius: 6px; margin-bottom: 20px;">
                    ✅ <?php echo e(session('msg')); ?>

                </div>
                <?php endif; ?>

                <div class="row" style="margin-bottom: 25px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px;">
                    <!-- Busca -->
                    <form method="GET" action="<?php echo e(route('admin.dinossauros')); ?>" style="display:flex; gap:10px; align-items:center; flex:1; min-width:280px;">
                        <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="🔍 Buscar por nome, período, dieta..." style="color:#fff; border-bottom:1px solid #666; margin:0;">
                        <button type="submit" class="btn waves-effect waves-light grey darken-3">Filtrar</button>
                        <?php if(request('q')): ?>
                            <a href="<?php echo e(route('admin.dinossauros')); ?>" class="btn-flat grey-text">Limpar</a>
                        <?php endif; ?>
                    </form>

                    <a href="<?php echo e(route('admin.dinossauros.adicionar')); ?>" class="btn waves-effect waves-light amber darken-3" style="font-weight:600">
                        <i class="material-icons left">add</i> Novo Dinossauro
                    </a>
                </div>

                <table class="highlight responsive-table" style="color: #e0e0e0;">
                    <thead>
                        <tr style="border-bottom: 1px solid #333;">
                            <th>Foto</th>
                            <th>Nome</th>
                            <th>Período</th>
                            <th>Dieta</th>
                            <th>Tipo</th>
                            <th class="center-align">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr style="border-bottom: 1px solid #222;">
                            <td>
                                <?php if($row->imagem_url): ?>
                                    <img src="<?php echo e($row->imagem_url); ?>" alt="<?php echo e($row->nome); ?>" style="width: 55px; height: 55px; object-fit: cover; border-radius: 8px; border: 2px solid #444;">
                                <?php else: ?>
                                    <span style="font-size:2rem">🦴</span>
                                <?php endif; ?>
                            </td>
                            <td style="font-weight:600; font-size:1.05rem;"><?php echo e($row->nome); ?></td>
                            <td><?php echo e($row->periodo ?? '—'); ?></td>
                            <td>
                                <?php if($row->dieta): ?>
                                <span class="chip grey darken-3 white-text"><?php echo e($row->dieta); ?></span>
                                <?php else: ?>
                                —
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="chip <?php echo e($row->tipo_cadastro === 'automatico' ? 'teal darken-3' : 'grey darken-3'); ?> white-text" style="font-size:0.75rem">
                                    <?php echo e($row->tipo_cadastro === 'automatico' ? '🤖 Wikipedia' : '✏️ Manual'); ?>

                                </span>
                            </td>
                            <td class="center-align">
                                <a href="<?php echo e(route('admin.dinossauros.editar', $row->id)); ?>" class="btn-small waves-effect waves-light blue darken-3" title="Editar">
                                    <i class="material-icons">edit</i>
                                </a>
                                <a href="<?php echo e(route('admin.dinossauros.excluir', $row->id)); ?>" class="btn-small waves-effect waves-light red darken-3" title="Excluir" onclick="return confirm('Tem certeza que deseja excluir «<?php echo e($row->nome); ?>»?');">
                                    <i class="material-icons">delete</i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="center-align grey-text" style="padding: 40px;">
                                <span style="font-size:3rem">🦴</span>
                                <p>Nenhum dinossauro encontrado.</p>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="card-action center-align" style="border-top:1px solid #333; background: #0c0c0c;">
                <a href="<?php echo e(route('home')); ?>" class="amber-text text-lighten-3"><i class="material-icons tiny">arrow_back</i> Voltar para a Galeria Pública</a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.site', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/aventureiromax/dinocrud/resources/views/admin/dinossauros/index.blade.php ENDPATH**/ ?>