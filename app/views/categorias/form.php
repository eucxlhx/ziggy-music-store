<?php require __DIR__ . '/../admin/_erros.php'; ?>

<form method="post" action="<?= url('categorias/salvar') ?>" class="formulario js-validar" novalidate>
    <input type="hidden" name="id" value="<?= e($categoria['id']) ?>">

    <label>Nome *
        <input type="text" name="nome" value="<?= e($categoria['nome']) ?>" maxlength="60" data-obrigatorio data-min="2">
    </label>

    <label>Descrição
        <input type="text" name="descricao" value="<?= e($categoria['descricao']) ?>" maxlength="255">
    </label>

    <div class="botoes">
        <button type="submit" class="btn">Salvar</button>
        <a href="<?= url('categorias/index') ?>" class="btn btn-cinza">Cancelar</a>
    </div>
</form>
