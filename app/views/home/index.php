<?php if (!$busca && !$categoriaId): ?>
<section class="poster"><div class="poster-copy"><span class="imprint">ZIGGY MUSIC STORE</span><h1>Let’s<br><i>rock!</i></h1><p>Tudo que você precisa pra virar<br>uma estrela do rock</p><a class="botao" href="#produtos">Explorar instrumentos</a>
<nav class="tracks"><?php foreach ($categorias as $i=>$cat): ?><a href="<?= url() ?>&categoria=<?= $cat['id'] ?>"><b><?= sprintf('%02d',$i+1) ?></b> <?= e($cat['nome']) ?></a><?php endforeach; ?></nav></div></section>
<?php if ($destaques): ?>
<section class="weekly" aria-label="Instrumento da semana">
    <?php foreach ($destaques as $i => $p): ?>
        <?php
        $covers = ['press-01.webp'=>'01','press-04.webp'=>'04','press-05.webp'=>'05','press-08.webp'=>'08'];
        $cutout = $covers[$p['imagem'] ?? ''] ?? null;
        $photo = $cutout ? asset("img/spot-$cutout.webp") : imagemProduto($p['imagem']);
        ?>
        <article class="weekly-slide" <?= $i ? 'hidden' : '' ?>>
            <div class="platter">
                <img class="<?= $cutout ? 'instrument' : 'album-photo' ?>" src="<?= e($photo) ?>" alt="<?= e($p['nome']) ?>">
                <?php if (count($destaques) > 1): ?>
                    <button class="advance" type="button" aria-label="Próximo instrumento"></button>
                <?php endif; ?>
            </div>
            <h2>Instrumento <br>da semana</h2>
            <div class="weekly-info">
                <h3><?= e($p['nome']) ?></h3>
                <strong><?= dinheiro($p['preco']) ?></strong>
                <p><?= estoquePublico($p['estoque']) ?></p>
                <a class="botao" href="<?= url('home/produto') ?>&id=<?= $p['id'] ?>">Ver instrumento</a>
            </div>
        </article>
    <?php endforeach; ?>
</section>
<?php endif; ?>
<?php require __DIR__.'/kits.php'; ?>
<?php endif; ?>
<div class="com-lateral">

    <aside class="lateral">
        <h3>Categorias</h3>
        <ul>
            <li><a href="<?= url() ?>" class="<?= $categoriaId === 0 ? 'sel' : '' ?>">Todas</a></li>
            <?php foreach ($categorias as $cat): ?>
                <li>
                    <a href="<?= url() ?>&categoria=<?= $cat['id'] ?>" class="<?= $categoriaId == $cat['id'] ? 'sel' : '' ?>">
                        <?= e($cat['nome']) ?> <small>(<?= $cat['total_produtos'] ?>)</small>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </aside>

    <div>
        <h2 class="titulo-secao" id="produtos">
            <?php if ($busca !== ''): ?>
                Resultado para "<?= e($busca) ?>"
            <?php elseif ($categoriaId): ?>
                <?php foreach ($categorias as $cat) if ($cat['id'] == $categoriaId) echo e($cat['nome']); ?>
            <?php else: ?>
                Todos os produtos
            <?php endif; ?>
            <small>(<?= count($produtos) ?>)</small>
        </h2>

        <?php if (!$produtos): ?>
            <p class="vazio">Nenhum produto encontrado. <a href="<?= url() ?>">Ver todos</a></p>
        <?php endif; ?>

        <div class="grade-produtos">
            <?php foreach ($produtos as $p): ?>
                <?php require __DIR__ . '/_card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</div>
