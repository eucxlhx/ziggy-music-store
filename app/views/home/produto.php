<p class="trilha">
    <a href="<?= url() ?>">Início</a> /
    <a href="<?= url() ?>&categoria=<?= $produto['categoria_id'] ?>"><?= e($produto['categoria']) ?></a> /
    <?= e($produto['nome']) ?>
</p>

<div class="detalhe">
    <div class="detalhe-foto">
        <img src="<?= imagemProduto($produto['imagem']) ?>" alt="<?= e($produto['nome']) ?>">
    </div>

    <div class="detalhe-info">
        <h2><?= e($produto['nome']) ?></h2>
        <p class="detalhe-marca">Marca: <b><?= e($produto['marca'] ?: '-') ?></b> &middot; Cód. <?= str_pad($produto['id'], 4, '0', STR_PAD_LEFT) ?></p>

        <div class="detalhe-preco"><?= dinheiro($produto['preco']) ?></div>
        <p class="parcela">em até 10x de <?= dinheiro($produto['preco'] / 10) ?> sem juros</p>

        <?php if ($produto['estoque'] > 0): ?>
            <p class="disponivel"><?= estoquePublico($produto['estoque']) ?></p>

            <form action="<?= url('carrinho/adicionar') ?>" method="post" class="form-comprar">
                <input type="hidden" name="produto_id" value="<?= $produto['id'] ?>">
                <label>Qtd.
                    <input type="number" name="quantidade" value="1" min="1" max="<?= $produto['estoque'] ?>">
                </label>
                <button type="submit" class="botao">Adicionar ao carrinho</button>
            </form>
        <?php else: ?>
            <p class="esgotado">0 unidades em estoque</p>
        <?php endif; ?>

        <h3>Descrição</h3>
        <p><?= nl2br(e($produto['descricao'] ?: 'Sem descrição.')) ?></p>
    </div>
</div>

<p><a href="javascript:history.back()">&larr; voltar</a></p>
