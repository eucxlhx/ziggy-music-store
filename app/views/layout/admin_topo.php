<?php
// pra marcar no menu a pagina atual
$rotaAtual = explode('/', $_GET['r'] ?? '')[0];
function ativo(string $nome, string $atual): string {
    return $nome === $atual ? 'class="ativo"' : '';
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo ?? 'Painel') ?> | Painel <?= NOME_LOJA ?></title>
    <link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
<link rel="icon" type="image/svg+xml" href="<?= asset('img/ziggy-mark.svg') ?>"><link rel="stylesheet" href="<?= asset('css/press.css') ?>"></head>
<body>

<div class="painel">
    <aside class="menu-lateral">
        <div class="menu-logo">
            <img src="<?= asset('img/ziggy-mark.svg') ?>" alt="">
            <div>
                Ziggy Music Store
                <small>painel administrativo</small>
            </div>
        </div>

        <nav>
            <a href="<?= url('usados/painel') ?>">Segundo Ato</a>
            <a href="<?= url('admin/index') ?>" <?= ativo('admin', $rotaAtual) ?>>Dashboard</a>
            <a href="<?= url('pedidos/index') ?>" <?= ativo('pedidos', $rotaAtual) ?>>Pedidos</a>
            <a href="<?= url('produtos/index') ?>" <?= ativo('produtos', $rotaAtual) ?>>Produtos</a>
            <a href="<?= url('categorias/index') ?>" <?= ativo('categorias', $rotaAtual) ?>>Categorias</a>
            <a href="<?= url('fornecedores/index') ?>" <?= ativo('fornecedores', $rotaAtual) ?>>Fornecedores</a>
            <a href="<?= url('clientes/index') ?>" <?= ativo('clientes', $rotaAtual) ?>>Clientes</a>
            <?php if ($_SESSION['usuario_nivel'] === 'admin'): ?>
                <a href="<?= url('usuarios/index') ?>" <?= ativo('usuarios', $rotaAtual) ?>>Usuários</a>
            <?php endif; ?>
            <hr>
            <a href="<?= url() ?>" target="_blank">Ver loja</a>
            <a href="<?= url('auth/logout') ?>">Sair</a>
        </nav>
    </aside>

    <div class="area">
        <div class="barra-topo">
            <h1><?= e($titulo ?? '') ?></h1>
            <span><?= e($_SESSION['usuario_nome']) ?> (<?= e($_SESSION['usuario_nivel']) ?>)</span>
        </div>

        <div class="area-conteudo">
            <?php mostrarMensagem(); ?>
