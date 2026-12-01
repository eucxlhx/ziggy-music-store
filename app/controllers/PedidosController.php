<?php

class PedidosController extends Controller
{
    public function __construct()
    {
        $this->exigirAdmin();
    }

    public function index(): void
    {
        $status = $_GET['status'] ?? '';
        if (!in_array($status, Pedido::STATUS)) $status = '';

        $this->view('pedidos/index', [
            'titulo'  => 'Pedidos',
            'pedidos' => (new Pedido())->listar($status),
            'status'  => $status,
        ], 'admin');
    }

    public function ver(): void
    {
        $model = new Pedido();
        $pedido = $model->buscarPorId($this->idDaUrl());
        if (!$pedido) $this->redirecionar('pedidos/index');

        $this->view('pedidos/ver', [
            'titulo' => 'Pedido nº ' . $pedido['id'],
            'pedido' => $pedido,
            'itens'  => $model->buscarItens($pedido['id']),
        ], 'admin');
    }

    // pedido feito pelo balcao (funcionario escolhe o cliente e os produtos)
    public function novo(): void
    {
        $this->view('pedidos/novo', [
            'titulo'   => 'Novo pedido',
            'clientes' => (new Cliente())->listar(),
            'produtos' => (new Produto())->listar(),
            'erro'     => '',
        ], 'admin');
    }

    public function salvarNovo(): void
    {
        // junta os arrays produto_id[] e quantidade[] que vem do form
        $itens = [];
        $ids  = $_POST['produto_id'] ?? [];
        $qtds = $_POST['quantidade'] ?? [];

        foreach ($ids as $i => $produtoId) {
            if (!$produtoId) continue;
            $produtoId = (int) $produtoId;
            // se escolheu o mesmo produto duas vezes soma as quantidades
            $itens[$produtoId] = ($itens[$produtoId] ?? 0) + (int) ($qtds[$i] ?? 0);
        }

        $lista = [];
        foreach ($itens as $produtoId => $qtd) {
            $lista[] = ['produto_id' => $produtoId, 'quantidade' => $qtd];
        }

        $pedido = new Pedido([
            'cliente_id' => $_POST['cliente_id'] ?? 0,
            'status'     => $_POST['status'] ?? 'pendente',
            'observacao' => $_POST['observacao'] ?? '',
            'itens'      => $lista,
        ]);

        try {
            if ($pedido->cliente_id <= 0) {
                throw new Exception('Escolha o cliente.');
            }
            if ($pedido->status === 'cancelado') {
                throw new Exception('Não faz sentido criar um pedido já cancelado.');
            }
            $id = $pedido->cadastrar();
            mensagem('Pedido nº ' . $id . ' cadastrado.');
            $this->redirecionar('pedidos/ver', '&id=' . $id);
        } catch (Exception $e) {
            $this->view('pedidos/novo', [
                'titulo'   => 'Novo pedido',
                'clientes' => (new Cliente())->listar(),
                'produtos' => (new Produto())->listar(),
                'erro'     => $e->getMessage(),
            ], 'admin');
        }
    }

    public function editar(): void
    {
        $model = new Pedido();
        $pedido = $model->buscarPorId($this->idDaUrl());
        if (!$pedido) $this->redirecionar('pedidos/index');

        $this->view('pedidos/editar', [
            'titulo' => 'Editar pedido nº ' . $pedido['id'],
            'pedido' => $pedido,
            'itens'  => $model->buscarItens($pedido['id']),
        ], 'admin');
    }

    public function salvar(): void
    {
        $pedido = new Pedido($_POST);

        try {
            $pedido->editar();
            mensagem('Pedido atualizado.');
        } catch (Exception $e) {
            mensagem($e->getMessage(), 'erro');
        }
        $this->redirecionar('pedidos/ver', '&id=' . $pedido->id);
    }

    public function excluir(): void
    {
        (new Pedido(['id' => $this->idDaUrl()]))->excluir();
        mensagem('Pedido excluído.');
        $this->redirecionar('pedidos/index');
    }
}
