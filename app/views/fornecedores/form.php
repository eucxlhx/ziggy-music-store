<?php require __DIR__ . '/../admin/_erros.php'; ?>

<form method="post" action="<?= url('fornecedores/salvar') ?>" class="formulario js-validar" novalidate>
    <input type="hidden" name="id" value="<?= e($fornecedor['id']) ?>">

    <label>Nome / Razão social *
        <input type="text" name="nome" value="<?= e($fornecedor['nome']) ?>" maxlength="100" data-obrigatorio data-min="2">
    </label>

    <div class="linha">
        <label>CNPJ *
            <input type="text" name="cnpj" value="<?= e($fornecedor['cnpj']) ?>" class="mascara-cnpj" placeholder="00.000.000/0000-00" data-obrigatorio data-tipo="cnpj">
        </label>
        <label>Telefone
            <input type="text" name="telefone" value="<?= e($fornecedor['telefone']) ?>" class="mascara-telefone">
        </label>
    </div>

    <div class="linha">
        <label>E-mail
            <input type="email" name="email" value="<?= e($fornecedor['email']) ?>" data-tipo="email">
        </label>
        <label>Cidade
            <input type="text" name="cidade" value="<?= e($fornecedor['cidade']) ?>">
        </label>
    </div>

    <div class="botoes">
        <button type="submit" class="btn">Salvar</button>
        <a href="<?= url('fornecedores/index') ?>" class="btn btn-cinza">Cancelar</a>
    </div>
</form>
