<div class="caixa-form">
    <h2>Criar conta</h2>
    <p class="sub">Precisa de cadastro só para finalizar a compra.</p>

    <?php if ($erros): ?>
        <div class="alerta alerta-erro">
            <?php foreach ($erros as $er): ?><?= e($er) ?><br><?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= url('auth/cadastro') ?>" class="js-validar" novalidate>
        <label>Nome completo
            <input type="text" name="nome" value="<?= e($dados['nome'] ?? '') ?>" data-obrigatorio data-min="3">
        </label>
        <label>E-mail
            <input type="email" name="email" value="<?= e($dados['email'] ?? '') ?>" data-obrigatorio data-tipo="email">
        </label>
        <label>Telefone
            <input type="text" name="telefone" value="<?= e($dados['telefone'] ?? '') ?>" data-obrigatorio data-tipo="telefone" class="mascara-telefone" placeholder="(31) 99999-9999">
        </label>
        <label>Cidade
            <input type="text" name="cidade" value="<?= e($dados['cidade'] ?? '') ?>">
        </label>
        <label>Senha
            <input type="password" name="senha" id="senha" data-obrigatorio data-min="6">
        </label>
        <label>Confirmar senha
            <input type="password" name="confirma_senha" data-obrigatorio data-igual="senha">
        </label>
        <button type="submit" class="botao">Cadastrar</button>
    </form>

    <p>Já tem conta? <a href="<?= url('auth/login') ?>">Entrar</a></p>
</div>
