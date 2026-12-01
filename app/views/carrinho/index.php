<h2 class="titulo-secao">Minha setlist</h2>

<?php if (!$itens): ?>
    <p class="vazio">Seu carrinho está vazio. <a href="<?= url() ?>">Continuar comprando</a></p>
<?php else: ?>

<form action="<?= url('carrinho/atualizar') ?>" method="post">
    <table class="tabela-carrinho">
        <thead>
            <tr>
                <th colspan="2">Produto</th>
                <th>Preço</th>
                <th>Qtd.</th>
                <th>Subtotal</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($itens as $faixa => $item): ?>
            <tr>
                <td class="col-foto"><img src="<?= imagemProduto($item['imagem']) ?>" alt=""></td>
                <td><small><?= sprintf('%02d',$faixa+1) ?></small> <a href="<?= url('home/produto') ?>&id=<?= $item['id'] ?>"><?= e($item['nome']) ?></a></td>
                <td><?= dinheiro($item['preco']) ?></td>
                <td>
                    <input type="number" name="qtd[<?= $item['id'] ?>]" value="<?= $item['qtd'] ?>" min="0" max="<?= $item['estoque'] ?>" class="campo-qtd">
                </td>
                <td><?= dinheiro($item['subtotal']) ?></td>
                <td><small><?= sprintf('%02d',$faixa+1) ?></small> <a href="<?= url('carrinho/remover') ?>&id=<?= $item['id'] ?>" class="link-remover">remover</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <button type="submit" class="botao botao-claro">Atualizar quantidades</button>
</form>

<div class="resumo">
    <p>Total: <strong><?= dinheiro($total) ?></strong></p>

    <?php if (isset($_SESSION['cliente_id'])): ?>
        <form action="<?= url('carrinho/finalizar') ?>" method="post">
            <label>Observação (opcional)
                <input type="text" name="observacao" maxlength="255" placeholder="Ex: entregar depois das 14h">
            </label>
            <button type="submit" class="botao">Finalizar pedido</button>
        </form>
    <?php else: ?>
        <p>Para finalizar, <a href="<?= url('auth/login') ?>">entre na sua conta</a> ou <a href="<?= url('auth/cadastro') ?>">crie uma</a>.</p>
    <?php endif; ?>
</div>

<?php endif; ?>
