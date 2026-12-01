<div class="acoes-topo">
    <div class="abas-status">
        <a href="<?= url('pedidos/index') ?>" class="<?= $status === '' ? 'sel' : '' ?>">Todos</a>
        <?php foreach (Pedido::STATUS as $s): ?>
            <a href="<?= url('pedidos/index') ?>&status=<?= $s ?>" class="<?= $status === $s ? 'sel' : '' ?>"><?= ucfirst($s) ?></a>
        <?php endforeach; ?>
    </div>
    <a href="<?= url('pedidos/novo') ?>" class="btn">+ Novo pedido</a>
</div>

<table class="tabela">
    <thead>
        <tr>
            <th>Nº</th>
            <th>Cliente</th>
            <th>Data</th>
            <th>Status</th>
            <th>Total</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
    <?php if (!$pedidos): ?>
        <tr><td colspan="6" class="cinza">Nenhum pedido.</td></tr>
    <?php endif; ?>
    <?php foreach ($pedidos as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= e($p['cliente']) ?></td>
            <td><?= dataBr($p['data_pedido'], true) ?></td>
            <td><span class="status status-<?= $p['status'] ?>"><?= $p['status'] ?></span></td>
            <td><?= dinheiro($p['total']) ?></td>
            <td class="col-acoes">
                <a href="<?= url('pedidos/ver') ?>&id=<?= $p['id'] ?>">Ver</a>
                <a href="<?= url('pedidos/editar') ?>&id=<?= $p['id'] ?>">Editar</a>
                <a href="<?= url('pedidos/excluir') ?>&id=<?= $p['id'] ?>" class="excluir js-excluir"
                   data-msg="Excluir o pedido nº <?= $p['id'] ?>? Os produtos voltam para o estoque.">Excluir</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
