<?php require __DIR__ . '/../admin/_erros.php'; ?>

<form method="post" action="<?= url('usuarios/salvar') ?>" class="formulario js-validar" novalidate>
    <input type="hidden" name="id" value="<?= e($usuario['id']) ?>">

    <label>Nome *
        <input type="text" name="nome" value="<?= e($usuario['nome']) ?>" data-obrigatorio data-min="3">
    </label>

    <div class="linha">
        <label>E-mail *
            <input type="email" name="email" value="<?= e($usuario['email']) ?>" data-obrigatorio data-tipo="email">
        </label>
        <label>Nível
            <select name="nivel">
                <option value="funcionario" <?= $usuario['nivel'] === 'funcionario' ? 'selected' : '' ?>>Funcionário</option>
                <option value="admin" <?= $usuario['nivel'] === 'admin' ? 'selected' : '' ?>>Administrador</option>
            </select>
        </label>
    </div>

    <label>Senha <?= $usuario['id'] ? '(só preencha se quiser trocar)' : '*' ?>
        <input type="password" name="senha" <?= $usuario['id'] ? '' : 'data-obrigatorio' ?> data-min="6">
    </label>

    <div class="botoes">
        <button type="submit" class="btn">Salvar</button>
        <a href="<?= url('usuarios/index') ?>" class="btn btn-cinza">Cancelar</a>
    </div>
</form>
