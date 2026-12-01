<?php

class Controller
{
    /**
     * Carrega uma view passando as variaveis do array $dados.
     * $layout pode ser 'loja' (site publico) ou 'admin' (painel).
     */
    protected function view(string $arquivo, array $dados = [], string $layout = 'loja'): void
    {
        extract($dados);

        require __DIR__ . '/../views/layout/' . $layout . '_topo.php';
        require __DIR__ . '/../views/' . $arquivo . '.php';
        require __DIR__ . '/../views/layout/' . $layout . '_rodape.php';
    }

    protected function redirecionar(string $rota, string $extra = ''): void
    {
        header('Location: ' . url($rota) . $extra);
        exit;
    }

    // usado nas telas do painel. Se nao for usuario logado, volta pro login
    protected function exigirAdmin(): void
    {
        if (!isset($_SESSION['usuario_id'])) {
            mensagem('Faça login para acessar o painel.', 'erro');
            $this->redirecionar('auth/login');
        }
    }

    // algumas coisas (usuarios do sistema) so o nivel admin pode mexer
    protected function exigirNivelAdmin(): void
    {
        $this->exigirAdmin();
        if ($_SESSION['usuario_nivel'] !== 'admin') {
            mensagem('Apenas administradores podem acessar essa parte.', 'erro');
            $this->redirecionar('admin/index');
        }
    }

    protected function exigirCliente(): void
    {
        if (!isset($_SESSION['cliente_id'])) {
            mensagem('Entre na sua conta para continuar.', 'erro');
            $this->redirecionar('auth/login');
        }
    }

    protected function idDaUrl(): int
    {
        return (int) ($_GET['id'] ?? 0);
    }
}
