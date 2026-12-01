<?php
// funcoes pequenas usadas em varias views

function url(string $rota = 'home/index'): string
{
    return BASE_URL . '/index.php?r=' . $rota;
}

function asset(string $caminho): string
{
    return BASE_URL . '/public/' . $caminho;
}

// atalho pro htmlspecialchars
function e($texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

function dinheiro($valor): string
{
    return 'R$ ' . number_format((float) $valor, 2, ',', '.');
}

function dataBr(?string $data, bool $comHora = false): string
{
    if (!$data) return '-';
    return date($comHora ? 'd/m/Y H:i' : 'd/m/Y', strtotime($data));
}

// mensagem que aparece uma vez so (depois de salvar, excluir etc)
function mensagem(string $texto, string $tipo = 'ok'): void
{
    $_SESSION['msg'] = ['texto' => $texto, 'tipo' => $tipo];
}

function mostrarMensagem(): void
{
    if (!empty($_SESSION['msg'])) {
        $m = $_SESSION['msg'];
        echo '<div class="alerta alerta-' . e($m['tipo']) . '">' . e($m['texto']) . '</div>';
        unset($_SESSION['msg']);
    }
}

function imagemProduto(?string $imagem): string
{
    if ($imagem && file_exists(PASTA_UPLOADS . $imagem)) {
        return asset('uploads/' . $imagem);
    }
    return asset('img/sem-foto.svg');
}

function paginaNaoEncontrada(): void
{
    http_response_code(404);
    echo '<h2>Página não encontrada</h2><p><a href="' . url() . '">Voltar para a loja</a></p>';
    exit;
}

function totalItensCarrinho(): int
{
    return array_sum($_SESSION['carrinho'] ?? []);
}

function estoquePublico(int $quantidade): string
{
    return $quantidade . ($quantidade === 1 ? ' unidade em estoque' : ' unidades em estoque');
}
