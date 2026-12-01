<?php require __DIR__ . '/../admin/_erros.php'; ?>

<form method="post" action="<?= url('clientes/salvar') ?>" class="formulario js-validar" novalidate>
    <input type="hidden" name="id" value="<?= e($cliente['id']) ?>">

    <label>Nome *
        <input type="text" name="nome" value="<?= e($cliente['nome']) ?>" data-obrigatorio data-min="3">
    </label>

    <div class="linha">
        <label>E-mail *
            <input type="email" name="email" value="<?= e($cliente['email']) ?>" data-obrigatorio data-tipo="email">
        </label>
        <label>Telefone *
            <input type="text" name="telefone" value="<?= e($cliente['telefone']) ?>" class="mascara-telefone" data-obrigatorio data-tipo="telefone">
        </label>
    </div>

    <div class="linha">
        <label>Cidade
            <input type="text" name="cidade" value="<?= e($cliente['cidade']) ?>">
        </label>
        <label>Senha <?= $cliente['id'] ? '(só preencha se quiser trocar)' : '*' ?>
            <input type="password" name="senha" <?= $cliente['id'] ? '' : 'data-obrigatorio' ?> data-min="6">
        </label>
    </div>

    <div class="botoes">
        <button type="submit" class="btn">Salvar</button>
        <a href="<?= url('clientes/index') ?>" class="btn btn-cinza">Cancelar</a>
    </div>
</form>
