<?php $__env->startSection('titulo', 'Editar ' . $linha->nome . ' – DinoCRUD'); ?>

<?php $__env->startSection('conteudo'); ?>
<div class="row">
    <div class="col s12 m10 offset-m1">
        <div class="card black-card z-depth-5" style="margin-top: 20px; border: 1px solid #444; border-radius: 12px; background: #121212;">
            <div class="card-content white-text">
                <h4 class="center-align amber-text text-lighten-2" style="font-family:'Playfair Display',serif; font-weight: bold; margin-bottom: 25px;">
                    <i class="material-icons medium left" style="vertical-align:middle">edit</i> Editar «<?php echo e($linha->nome); ?>»
                </h4>

                <form method="POST" action="<?php echo e(route('admin.dinossauros.atualizar', $linha->id)); ?>" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <?php echo $__env->make('admin.dinossauros._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <div class="row center-align" style="margin-top: 30px;">
                        <a href="<?php echo e(route('admin.dinossauros')); ?>" class="btn waves-effect waves-light grey darken-2" style="margin-right: 10px;">
                            Cancelar
                        </a>
                        <button type="submit" class="btn waves-effect waves-light blue darken-2 btn-large">
                            <i class="material-icons left">update</i> Salvar Alterações
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.site', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/aventureiromax/dinocrud/resources/views/admin/dinossauros/editar.blade.php ENDPATH**/ ?>