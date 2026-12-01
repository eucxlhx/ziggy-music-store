<table class="tabela">
    <thead>
        <tr><th>Produto</th><th>Qtd.</th><th>Preço unit.</th><th>Subtotal</th></tr>
    </thead>
    <tbody>
    <?php foreach ($itens as $i): ?>
        <tr>
            <td><?= e($i['produto']) ?></td>
            <td><?= $i['quantidade'] ?></td>
            <td><?= dinheiro($i['preco_unitario']) ?></td>
            <td><?= dinheiro($i['subtotal']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr><td colspan="3" class="direita"><b>Total</b></td><td><b><?= dinheiro($pedido['total']) ?></b></td></tr>
    </tfoot>
</table>
