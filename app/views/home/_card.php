<article class="release">
<button class="record" type="button" aria-label="Girar disco: <?= e($p['nome']) ?>" aria-pressed="false"><span class="wax" aria-hidden="true"></span><span class="sleeve"><img loading="lazy" src="<?= e(imagemProduto($p['imagem'])) ?>" alt=""><small><?= e($p['marca']) ?> / ZIGGY</small></span></button>
<span class="card-categoria"><?= e($p['categoria']) ?></span>
    <a href="<?= url('home/produto') ?>&id=<?= $p['id'] ?>" class="card-nome"><?= e($p['nome']) ?></a>
    <?php if (!empty($p['popular'])): ?><small class="selo">Aprovado por roqueiros</small><?php endif; ?><span class="card-marca"><?= e($p['marca']) ?></span>
    <div class="card-preco"><?= dinheiro($p['preco']) ?></div>
    <small><?= estoquePublico($p['estoque']) ?></small>
    <?php if ($p['estoque'] > 0): ?>
        <small class="parcela">ou 10x de <?= dinheiro($p['preco'] / 10) ?></small>
    <?php else: ?>
        <small class="esgotado">Esgotado</small>
    <?php endif; ?>
</article>