<h2 class="titulo-secao">Meus pedidos</h2>

<?php if (!$pedidos): ?>
    <p class="vazio">Você ainda não fez nenhum pedido. <a href="<?= url() ?>">Ir para a loja</a></p>
<?php endif; ?>

<?php foreach ($pedidos as $p): ?>
    <div class="pedido-cliente">
        <div class="pedido-cliente-topo">
            <b>Pedido nº <?= $p['id'] ?></b>
            <span><?= dataBr($p['data_pedido'], true) ?></span>
            <span class="status status-<?= $p['status'] ?>"><?= ucfirst($p['status']) ?></span>
            <b><?= dinheiro($p['total']) ?></b>
        </div>
        <ul>
            <?php foreach ($p['itens'] as $i): ?>
                <li><?= $i['quantidade'] ?>x <?= e($i['produto']) ?> - <?= dinheiro($i['preco_unitario']) ?></li>
            <?php endforeach; ?>
        </ul>
        <?php if ($p['observacao']): ?>
            <small>Obs: <?= e($p['observacao']) ?></small>
        <?php endif; ?>
    </div>
<?php endforeach; ?>
