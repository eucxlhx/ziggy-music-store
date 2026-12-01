<h1>Anunciar instrumento</h1>
<form class="listing" method="post" enctype="multipart/form-data">
<input type="hidden" name="token" value="<?= e($token) ?>">
<?php if ($erro): ?><p role="alert"><?= e($erro) ?></p><?php endif; ?>
<label>Instrumento <input required maxlength="120" name="nome" value="<?= e($item['nome']??'') ?>"></label>
<label>Preço em reais <input required type="number" step=".01" min=".01" max="99999999" name="preco" value="<?= e($item['preco']??'') ?>"></label>
<label>Conservação <select name="estado"><?php foreach(['Excelente','Bom','Com marcas'] as $estado): ?><option <?= ($item['estado']??'')===$estado?'selected':'' ?>><?= $estado ?></option><?php endforeach; ?></select></label>
<label>História da peça <textarea required maxlength="4000" name="historia"><?= e($item['historia']??'') ?></textarea></label>
<label>Foto até 4 MB <input <?= empty($item['imagem'])?'required':'' ?> type="file" accept="image/jpeg,image/png,image/webp" name="foto"></label>
<p>Seu e-mail de cadastro ficará visível para contato no anúncio aprovado</p><button class="botao">Enviar para aprovação</button></form>
