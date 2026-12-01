<div class="acoes-topo">
    <form method="get" action="<?= BASE_URL ?>/index.php" class="filtro">
        <input type="hidden" name="r" value="produtos/index">
        <input type="text" name="busca" value="<?= e($busca) ?>" placeholder="Nome ou marca">
        <select name="categoria">
            <option value="0">Todas as categorias</option>
            <?php foreach ($categorias as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $cat == $c['id'] ? 'selected' : '' ?>><?= e($c['nome']) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-cinza">Filtrar</button>
    </form>
    <a href="<?= url('produtos/novo') ?>" class="btn">+ Novo produto</a>
</div>

<table class="tabela">
    <thead>
        <tr>
            <th></th>
            <th>Produto</th>
            <th>Categoria</th>
            <th>Fornecedor</th>
            <th>Preço</th>
            <th>Estoque</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
    <?php if (!$produtos): ?>
        <tr><td colspan="7" class="cinza">Nenhum produto encontrado.</td></tr>
    <?php endif; ?>
    <?php foreach ($produtos as $p): ?>
        <tr>
            <td class="col-mini"><img src="<?= imagemProduto($p['imagem']) ?>" alt=""></td>
            <td>
                <?= e($p['nome']) ?>
                <?php if ($p['destaque']): ?><span class="etiqueta">destaque</span><?php endif; ?>
                <br><small class="cinza"><?= e($p['marca']) ?></small>
            </td>
            <td><?= e($p['categoria']) ?></td>
            <td><?= e($p['fornecedor'] ?? '-') ?></td>
            <td><?= dinheiro($p['preco']) ?></td>
            <td class="<?= $p['estoque'] <= 3 ? 'texto-vermelho' : '' ?>"><?= $p['estoque'] ?></td>
            <td class="col-acoes">
                <a href="<?= url('produtos/editar') ?>&id=<?= $p['id'] ?>">Editar</a>
                <a href="<?= url('produtos/excluir') ?>&id=<?= $p['id'] ?>" class="excluir js-excluir"
                   data-msg="Excluir o produto <?= e($p['nome']) ?>?">Excluir</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
