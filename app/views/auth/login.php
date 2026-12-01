<div class="caixa-form">
    <h2>Entrar</h2>
    <div class="passes"><h3>Acessos de teste</h3>
<?php foreach ([['Cliente','evandro@ziggymusic.test','77777'],['Administrador','freddy@mercury.com','88888']] as [$perfil,$login,$senhaTeste]): ?>
<button type="button" data-login="<?= e($login) ?>" data-pass="<?= e($senhaTeste) ?>"><strong><?= $perfil ?></strong><span>Email: <?= e($login) ?></span><span>Senha: <?= e($senhaTeste) ?></span></button>
<?php endforeach; ?></div>

    <?php if ($erro): ?>
        <div class="alerta alerta-erro"><?= e($erro) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= url('auth/login') ?>" class="js-validar" novalidate>
        <label>E-mail
            <input type="email" name="email" value="<?= e($email) ?>" data-obrigatorio data-tipo="email">
        </label>
        <label>Senha
            <input type="password" name="senha" data-obrigatorio>
        </label>
        <button type="submit" class="botao">Entrar</button>
    </form>

    <p>Ainda não tem conta? <a href="<?= url('auth/cadastro') ?>">Cadastre-se</a></p>
</div>
