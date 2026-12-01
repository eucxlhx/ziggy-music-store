<div class="cartoes">
    <div class="cartao">
        <span>Total vendido</span>
        <strong><?= dinheiro($totalVendido) ?></strong>
        <small>sem contar cancelados</small>
    </div>
    <div class="cartao">
        <span>Pedidos</span>
        <strong><?= $totalPedidos ?></strong>
        <small><?= $porStatus['pendente'] ?> pendente(s)</small>
    </div>
    <div class="cartao">
        <span>Produtos</span>
        <strong><?= $totalProdutos ?></strong>
        <small><?= count($estoqueBaixo) ?> com estoque baixo</small>
    </div>
    <div class="cartao">
        <span>Clientes</span>
        <strong><?= $totalClientes ?></strong>
        <small>cadastrados</small>
    </div>
</div>

<div class="duas-colunas">
    <div class="bloco">
        <h3>Vendas por mês</h3>
        <?php if (!$vendasMes): ?>
            <p class="cinza">Nenhuma venda ainda.</p>
        <?php else: ?>
            <?php $maior = max(array_column($vendasMes, 'valor')); ?>
            <table class="tabela">
                <tr><th>Mês</th><th>Pedidos</th><th>Valor</th><th></th></tr>
                <?php foreach ($vendasMes as $v): ?>
                    <tr>
                        <td><?= $v['mes'] ?></td>
                        <td><?= $v['qtd'] ?></td>
                        <td><?= dinheiro($v['valor']) ?></td>
                        <td class="col-barra">
                            <div class="barra" style="width: <?= round($v['valor'] / $maior * 100) ?>%"></div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>

    <div class="bloco">
        <h3>Produtos mais vendidos</h3>
        <table class="tabela">
            <tr><th>Produto</th><th>Qtd.</th><th>Valor</th></tr>
            <?php foreach ($maisVendidos as $m): ?>
                <tr>
                    <td><?= e($m['nome']) ?></td>
                    <td><?= $m['qtd'] ?></td>
                    <td><?= dinheiro($m['valor']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

<div class="duas-colunas">
    <div class="bloco">
        <h3>Últimos pedidos</h3>
        <table class="tabela">
            <tr><th>Nº</th><th>Cliente</th><th>Data</th><th>Status</th><th>Total</th></tr>
            <?php foreach ($ultimos as $p): ?>
                <tr>
                    <td><a href="<?= url('pedidos/ver') ?>&id=<?= $p['id'] ?>"><?= $p['id'] ?></a></td>
                    <td><?= e($p['cliente']) ?></td>
                    <td><?= dataBr($p['data_pedido']) ?></td>
                    <td><span class="status status-<?= $p['status'] ?>"><?= $p['status'] ?></span></td>
                    <td><?= dinheiro($p['total']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div class="bloco">
        <h3>Estoque baixo (3 ou menos)</h3>
        <?php if (!$estoqueBaixo): ?>
            <p class="cinza">Tudo certo com o estoque.</p>
        <?php else: ?>
            <table class="tabela">
                <tr><th>Produto</th><th>Estoque</th><th></th></tr>
                <?php foreach ($estoqueBaixo as $p): ?>
                    <tr>
                        <td><?= e($p['nome']) ?></td>
                        <td class="<?= $p['estoque'] == 0 ? 'texto-vermelho' : '' ?>"><?= $p['estoque'] ?></td>
                        <td><a href="<?= url('produtos/editar') ?>&id=<?= $p['id'] ?>">repor</a></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>
</div>
