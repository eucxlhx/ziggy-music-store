<?php require __DIR__ . '/../admin/_erros.php'; ?>

<form method="post" action="<?= url('produtos/salvar') ?>" enctype="multipart/form-data" class="formulario js-validar" novalidate>
    <input type="hidden" name="id" value="<?= e($produto['id']) ?>">

    <label>Nome do produto *
        <input type="text" name="nome" value="<?= e($produto['nome']) ?>" maxlength="120" data-obrigatorio data-min="2">
    </label>

    <div class="linha">
        <label>Categoria *
            <select name="categoria_id" data-obrigatorio>
                <option value="">Selecione...</option>
                <?php foreach ($categorias as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= $produto['categoria_id'] == $c['id'] ? 'selected' : '' ?>><?= e($c['nome']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Fornecedor
            <select name="fornecedor_id">
                <option value="">Nenhum</option>
                <?php foreach ($fornecedores as $f): ?>
                    <option value="<?= $f['id'] ?>" <?= $produto['fornecedor_id'] == $f['id'] ? 'selected' : '' ?>><?= e($f['nome']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
    </div>

    <div class="linha">
        <label>Marca
            <input type="text" name="marca" value="<?= e($produto['marca']) ?>" maxlength="60">
        </label>
        <label>Preço (R$) *
            <input type="number" name="preco" step="0.01" min="0.01" value="<?= e($produto['preco']) ?>" data-obrigatorio data-tipo="positivo">
        </label>
        <label>Estoque *
            <input type="number" name="estoque" min="0" value="<?= e($produto['estoque']) ?>" data-obrigatorio>
        </label>
    </div>

    <label>Descrição
        <textarea name="descricao" rows="4"><?= e($produto['descricao']) ?></textarea>
    </label>

    <div class="linha linha-foto">
        <img src="<?= imagemProduto($produto['imagem'] ?? '') ?>" alt="" id="previa-foto" class="previa">
        <label>Foto (JPG, PNG ou WEBP até 2MB)
            <input type="file" name="imagem" accept=".jpg,.jpeg,.png,.webp" data-previa="previa-foto">
            <?php if (!empty($produto['id'])): ?>
                <small class="cinza">Deixe em branco para manter a foto atual.</small>
            <?php endif; ?>
        </label>
    </div>

    <label class="check">
        <input type="checkbox" name="destaque" value="1" <?= !empty($produto['destaque']) ? 'checked' : '' ?>>
        Mostrar nos destaques da página inicial
    </label>

    <div class="botoes">
        <button type="submit" class="btn">Salvar</button>
        <a href="<?= url('produtos/index') ?>" class="btn btn-cinza">Cancelar</a>
    </div>
</form>
