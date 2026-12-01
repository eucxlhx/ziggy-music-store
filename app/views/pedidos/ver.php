<div class="bloco">
    <p><b>Cliente:</b> <?= e($pedido['cliente']) ?> &middot; <?= e($pedido['cliente_email']) ?> &middot; <?= e($pedido['cliente_telefone']) ?></p>
    <p><b>Data:</b> <?= dataBr($pedido['data_pedido'], true) ?></p>
    <p><b>Status:</b> <span class="status status-<?= $pedido['status'] ?>"><?= $pedido['status'] ?></span></p>
    <?php if ($pedido['observacao']): ?>
        <p><b>Observação:</b> <?= e($pedido['observacao']) ?></p>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/_itens.php'; ?>

<div class="botoes">
    <a href="<?= url('pedidos/editar') ?>&id=<?= $pedido['id'] ?>" class="btn">Alterar status</a>
    <a href="<?= url('pedidos/index') ?>" class="btn btn-cinza">Voltar</a>
</div>
