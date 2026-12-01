<?php

// Dashboard do painel administrativo
class AdminController extends Controller
{
    public function index(): void
    {
        $this->exigirAdmin();

        $pedido  = new Pedido();
        $produto = new Produto();
        $cliente = new Cliente();

        $this->view('admin/dashboard', [
            'titulo'        => 'Dashboard',
            'totalProdutos' => $produto->contar(),
            'totalClientes' => $cliente->contar(),
            'totalPedidos'  => $pedido->contar(),
            'totalVendido'  => $pedido->totalVendido(),
            'porStatus'     => $pedido->contarPorStatus(),
            'vendasMes'     => $pedido->vendasPorMes(),
            'maisVendidos'  => $pedido->maisVendidos(),
            'estoqueBaixo'  => $produto->estoqueBaixo(),
            'ultimos'       => array_slice($pedido->listar(), 0, 5),
        ], 'admin');
    }
}
