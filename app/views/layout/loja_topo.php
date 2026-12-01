<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo ?? '') ?> | <?= NOME_LOJA ?></title>
    <link rel="stylesheet" href="<?= asset('css/loja.css') ?>">
<link rel="icon" type="image/svg+xml" href="<?= asset('img/ziggy-mark.svg') ?>"><link rel="stylesheet" href="<?= asset('css/press.css') ?>"></head>
<body>

<header class="cabecalho">
    <div class="container cabecalho-linha">
        <a href="<?= url() ?>" class="logo">
            <img class="spark" src="<?= asset('img/ziggy-mark.svg') ?>" alt=""><strong>Ziggy</strong><small>MUSIC STORE</small></a>

        <form action="<?= BASE_URL ?>/index.php" method="get" class="busca">
            <input type="hidden" name="r" value="home/index">
            <input type="text" name="busca" placeholder="Procurar violão, guitarra, cordas..." value="<?= e($_GET['busca'] ?? '') ?>">
            <button type="submit">Buscar</button>
        </form>

        <nav class="menu-usuario"><a href="<?= url('usados/index') ?>">Segundo Ato</a>
            <?php if (isset($_SESSION['cliente_id'])): ?>
                <span>Olá, <?= e(explode(' ', $_SESSION['cliente_nome'])[0]) ?></span>
                <a href="<?= url('conta/index') ?>">Meus pedidos</a>
                <a href="<?= url('auth/logout') ?>">Sair</a>
            <?php elseif (isset($_SESSION['usuario_id'])): ?>
                <a href="<?= url('admin/index') ?>">Painel</a>
                <a href="<?= url('auth/logout') ?>">Sair</a>
            <?php else: ?>
                <a href="<?= url('auth/login') ?>">Entrar</a>
                <a href="<?= url('auth/cadastro') ?>">Criar conta</a>
            <?php endif; ?>
            <a href="<?= url('carrinho/index') ?>" class="link-carrinho">
                Setlist <span class="qtd-carrinho"><?= totalItensCarrinho() ?></span>
            </a>
        </nav>
    </div>
</header>

<main class="container conteudo">
    <?php mostrarMensagem(); ?>
