<?php

// Area do cliente logado (meus pedidos)
class ContaController extends Controller
{
    public function index(): void
    {
        $this->exigirCliente();

        $pedidoModel = new Pedido();
        $pedidos = $pedidoModel->listarPorCliente($_SESSION['cliente_id']);

        // ja busca os itens de cada pedido pra mostrar na tela
        foreach ($pedidos as $i => $p) {
            $pedidos[$i]['itens'] = $pedidoModel->buscarItens($p['id']);
        }

        $this->view('conta/index', ['titulo' => 'Meus pedidos', 'pedidos' => $pedidos]);
    }
}
