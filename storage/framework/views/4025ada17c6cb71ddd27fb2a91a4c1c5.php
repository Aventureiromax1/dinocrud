<div class="row" style="background:#1e1e1e;padding:15px;border-radius:8px;border:1px dashed #e0a96d;margin-bottom:25px;">
    <div class="col s12">
        <span class="amber-text text-lighten-3" style="font-weight:600"><i class="material-icons tiny">auto_awesome</i> Preenchimento Automático (Wikipedia API)</span>
        <p class="grey-text text-lighten-1" style="font-size:0.85rem;margin:5px 0 10px 0;">
            Digite o nome do dinossauro para consultar e preencher os dados automaticamente:
        </p>
        <div class="row" style="margin-bottom:0;display:flex;align-items:center;flex-wrap:wrap;gap:10px;">
            <div class="input-field col s12 m8" style="margin:0;">
                <input id="wiki_search_input" type="text" placeholder="Ex: Tyrannosaurus rex, Velociraptor, Triceratops...">
            </div>
            <div class="col s12 m3">
                <button type="button" class="btn waves-effect waves-light amber darken-3" onclick="consultarWiki()">
                    <i class="material-icons left">search</i> Buscar
                </button>
            </div>
        </div>
        <div id="wiki_status" style="font-size:0.85rem;margin-top:8px;"></div>
    </div>
</div>

<input type="hidden" name="tipo_cadastro" id="tipo_cadastro" value="<?php echo e(isset($linha->tipo_cadastro) ? $linha->tipo_cadastro : 'manual'); ?>">

<div class="row">
    <div class="input-field col s12 m6">
        <i class="material-icons prefix">pets</i>
        <input id="nome" type="text" name="nome" value="<?php echo e(isset($linha->nome) ? $linha->nome : ''); ?>" required>
        <label for="nome" class="<?php echo e(isset($linha->nome) ? 'active' : ''); ?>">Nome do Dinossauro *</label>
    </div>

    <div class="input-field col s12 m6">
        <i class="material-icons prefix">hourglass_empty</i>
        <select name="periodo" id="periodo">
            <option value="" disabled <?php echo e(!isset($linha->periodo) ? 'selected' : ''); ?>>Selecione o Período</option>
            <?php $__currentLoopData = ['Triássico', 'Jurássico', 'Cretáceo', 'Permiano', 'Devoniano', 'Outro']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($p); ?>" <?php echo e(isset($linha->periodo) && $linha->periodo == $p ? 'selected' : ''); ?>><?php echo e($p); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <label>Período Geológico</label>
    </div>
</div>

<div class="row">
    <div class="input-field col s12 m4">
        <i class="material-icons prefix">restaurant</i>
        <select name="dieta" id="dieta">
            <option value="" disabled <?php echo e(!isset($linha->dieta) ? 'selected' : ''); ?>>Selecione a Dieta</option>
            <?php $__currentLoopData = ['Carnívoro', 'Herbívoro', 'Onívoro', 'Piscívoro']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($d); ?>" <?php echo e(isset($linha->dieta) && $linha->dieta == $d ? 'selected' : ''); ?>><?php echo e($d); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <label>Dieta</label>
    </div>

    <div class="input-field col s12 m4">
        <i class="material-icons prefix">straighten</i>
        <input id="comprimento" type="text" name="comprimento" value="<?php echo e(isset($linha->comprimento) ? $linha->comprimento : ''); ?>" placeholder="Ex: 12 metros">
        <label for="comprimento" class="<?php echo e(isset($linha->comprimento) ? 'active' : ''); ?>">Comprimento</label>
    </div>

    <div class="input-field col s12 m4">
        <i class="material-icons prefix">fitness_center</i>
        <input id="peso" type="text" name="peso" value="<?php echo e(isset($linha->peso) ? $linha->peso : ''); ?>" placeholder="Ex: 8 toneladas">
        <label for="peso" class="<?php echo e(isset($linha->peso) ? 'active' : ''); ?>">Peso Estimado</label>
    </div>
</div>

<div class="row">
    <div class="input-field col s12">
        <i class="material-icons prefix">description</i>
        <textarea id="descricao" name="descricao" class="materialize-textarea"><?php echo e(isset($linha->descricao) ? $linha->descricao : ''); ?></textarea>
        <label for="descricao" class="<?php echo e(isset($linha->descricao) ? 'active' : ''); ?>">Descrição & Características</label>
    </div>
</div>

<div class="row">
    <div class="input-field col s12 m6">
        <i class="material-icons prefix">link</i>
        <input id="imagem_url" type="text" name="imagem_url" value="<?php echo e(isset($linha->imagem_url) ? $linha->imagem_url : ''); ?>" placeholder="https://...">
        <label for="imagem_url" class="<?php echo e(isset($linha->imagem_url) ? 'active' : ''); ?>">URL da Imagem Direta</label>
    </div>

    <div class="file-field input-field col s12 m6">
        <div class="btn amber darken-3">
            <span>Arquivo</span>
            <input type="file" name="imagem" accept="image/*">
        </div>
        <div class="file-path-wrapper">
            <input class="file-path validate" type="text" placeholder="Ou faça upload de arquivo local">
        </div>
    </div>
</div>

<script>
async function consultarWiki() {
    var termo = document.getElementById('wiki_search_input').value.trim();
    var status = document.getElementById('wiki_status');
    if (!termo) return;

    status.innerHTML = '<span class="amber-text">🔍 Consultando API da Wikipedia...</span>';

    try {
        var resp = await fetch('<?php echo e(route("dinossauro.buscar_wiki")); ?>?nome=' + encodeURIComponent(termo));
        var dados = await resp.json();

        if (dados.erro) {
            status.innerHTML = '<span class="red-text">❌ ' + dados.erro + '</span>';
            return;
        }

        if (dados.nome) {
            document.getElementById('nome').value = dados.nome;
            document.querySelector("label[for='nome']").classList.add('active');
        }

        if (dados.descricao) {
            document.getElementById('descricao').value = dados.descricao;
            document.querySelector("label[for='descricao']").classList.add('active');
            M.textareaAutoResize(document.getElementById('descricao'));
        }

        if (dados.imagem_url) {
            document.getElementById('imagem_url').value = dados.imagem_url;
            document.querySelector("label[for='imagem_url']").classList.add('active');
        }

        if (dados.periodo) {
            var selPeriodo = document.getElementById('periodo');
            for (var i = 0; i < selPeriodo.options.length; i++) {
                if (selPeriodo.options[i].value.toLowerCase() === dados.periodo.toLowerCase()) {
                    selPeriodo.selectedIndex = i;
                    break;
                }
            }
            M.FormSelect.init(selPeriodo);
        }

        if (dados.dieta) {
            var selDieta = document.getElementById('dieta');
            for (var j = 0; j < selDieta.options.length; j++) {
                if (selDieta.options[j].value.toLowerCase() === dados.dieta.toLowerCase()) {
                    selDieta.selectedIndex = j;
                    break;
                }
            }
            M.FormSelect.init(selDieta);
        }

        document.getElementById('tipo_cadastro').value = 'automatico';
        status.innerHTML = '<span class="green-text">✅ Dados preenchidos com sucesso via Wikipedia!</span>';

    } catch (err) {
        status.innerHTML = '<span class="red-text">❌ Falha na conexão com a API.</span>';
    }
}
</script>
<?php /**PATH /Users/aventureiromax/dinocrud/resources/views/admin/dinossauros/_form.blade.php ENDPATH**/ ?>