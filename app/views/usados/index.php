<?php if (!$painel): ?><header class="used"><h1>Segundo Ato <i class="bolt" aria-hidden="true"></i></h1><p>Instrumentos usados com história pra contar</p><a class="botao" href="<?= url('usados/editar') ?>">Anunciar meu instrumento</a></header><?php endif; ?>
<div class="grade-produtos">
<?php foreach($anuncios as $a): $dono=$cliente===$a['cliente_id'] || $cliente===(int)$a['cliente_id']; ?>
<article class="card-produto"><img src="<?= e(imagemProduto($a['imagem'])) ?>" alt="<?= e($a['nome']) ?>"><small><?= e($a['estado']) ?> · <?= e($a['status']) ?></small><h2><?= e($a['nome']) ?></h2><b><?= dinheiro($a['preco']) ?></b><p><?= e($a['historia']) ?></p>
<?php if ($a['status']==='publicado'): ?><a href="mailto:<?= e($a['email']) ?>">Falar com vendedor</a><?php endif; ?>
<?php if ($dono && $a['status']!=='vendido'): ?><a href="<?= url('usados/editar') ?>&id=<?= $a['id'] ?>">Editar anúncio</a><?php endif; ?>
<form method="post" action="<?= url('usados/status') ?>&id=<?= $a['id'] ?>"><input type="hidden" name="token" value="<?= e($token) ?>">
<?php if ($painel && $a['status']==='pendente'): ?><button name="status" value="publicado">Aprovar</button> <button name="status" value="recusado">Recusar</button><?php elseif ($dono && $a['status']==='publicado'): ?><button name="status" value="vendido">Marcar como vendido</button><?php endif; ?></form></article>
<?php endforeach; ?></div>
