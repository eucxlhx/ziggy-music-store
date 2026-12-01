<div class="acoes-topo">
    <a href="<?= url('categorias/novo') ?>" class="btn">+ Nova categoria</a>
</div>

<table class="tabela">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Descrição</th>
            <th>Produtos</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($categorias as $c): ?>
        <tr>
            <td><?= $c['id'] ?></td>
            <td><?= e($c['nome']) ?></td>
            <td><?= e($c['descricao']) ?></td>
            <td><?= $c['total_produtos'] ?></td>
            <td class="col-acoes">
                <a href="<?= url('categorias/editar') ?>&id=<?= $c['id'] ?>">Editar</a>
                <a href="<?= url('categorias/excluir') ?>&id=<?= $c['id'] ?>" class="excluir js-excluir"
                   data-msg="Excluir a categoria <?= e($c['nome']) ?>?">Excluir</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
