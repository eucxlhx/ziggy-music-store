<p class="cinza">Cliente: <?= e($pedido['cliente']) ?> &middot; feito em <?= dataBr($pedido['data_pedido'], true) ?></p>

<?php require __DIR__ . '/_itens.php'; ?>

<form method="post" action="<?= url('pedidos/salvar') ?>" class="formulario">
    <input type="hidden" name="id" value="<?= $pedido['id'] ?>">

    <label>Status
        <select name="status" id="status-pedido" data-atual="<?= $pedido['status'] ?>">
            <?php foreach (Pedido::STATUS as $s): ?>
                <option value="<?= $s ?>" <?= $pedido['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <?php if ($pedido['status'] === 'cancelado'): ?>
        <small class="cinza">Esse pedido está cancelado e não pode mais voltar para outro status.</small>
    <?php else: ?>
        <small class="cinza">Ao cancelar, os produtos voltam automaticamente para o estoque.</small>
    <?php endif; ?>

    <label>Observação
        <input type="text" name="observacao" value="<?= e($pedido['observacao']) ?>" maxlength="255">
    </label>

    <div class="botoes">
        <button type="submit" class="btn">Salvar</button>
        <a href="<?= url('pedidos/ver') ?>&id=<?= $pedido['id'] ?>" class="btn btn-cinza">Cancelar</a>
    </div>
</form>
