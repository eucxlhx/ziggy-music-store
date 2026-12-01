<?php
/*
 * Ziggy Music Store - ponto de entrada do sistema
 * Todas as paginas passam por aqui: index.php?r=controller/acao&id=...
 */
session_start();

require_once __DIR__ . '/app/config/config.php';
require_once __DIR__ . '/app/core/Conexao.php';
require_once __DIR__ . '/app/core/Model.php';
require_once __DIR__ . '/app/core/Controller.php';
require_once __DIR__ . '/app/core/helpers.php';

// carrega models e controllers sozinho quando a classe for usada
spl_autoload_register(function ($classe) {
    $pastas = ['app/models/', 'app/controllers/'];
    foreach ($pastas as $pasta) {
        $arquivo = __DIR__ . '/' . $pasta . $classe . '.php';
        if (file_exists($arquivo)) {
            require_once $arquivo;
            return;
        }
    }
});

$rota = $_GET['r'] ?? 'home/index';
$partes = explode('/', trim($rota, '/'));

$nomeController = ucfirst(strtolower($partes[0])) . 'Controller';
$acao = $partes[1] ?? 'index';

// so aceita letras no nome, pra ninguem tentar incluir arquivo estranho
if (!preg_match('/^[A-Za-z]+$/', $nomeController) || !preg_match('/^[A-Za-z]+$/', $acao)) {
    paginaNaoEncontrada();
}

if (!class_exists($nomeController)) {
    paginaNaoEncontrada();
}

$controller = new $nomeController();

if (!method_exists($controller, $acao)) {
    paginaNaoEncontrada();
}

$controller->$acao();
