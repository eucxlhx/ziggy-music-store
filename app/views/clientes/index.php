<div class="acoes-topo">
    <span class="cinza"><?= count($clientes) ?> cliente(s)</span>
    <a href="<?= url('clientes/novo') ?>" class="btn">+ Novo cliente</a>
</div>

<table class="tabela">
    <thead>
        <tr>
            <th>Nome</th>
            <th>E-mail</th>
            <th>Telefone</th>
            <th>Cidade</th>
            <th>Pedidos</th>
            <th>Cadastro</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($clientes as $c): ?>
        <tr>
            <td><?= e($c['nome']) ?></td>
            <td><?= e($c['email']) ?></td>
            <td><?= e($c['telefone']) ?></td>
            <td><?= e($c['cidade']) ?></td>
            <td><?= $c['qtd_pedidos'] ?></td>
            <td><?= dataBr($c['created_at']) ?></td>
            <td class="col-acoes">
                <a href="<?= url('clientes/editar') ?>&id=<?= $c['id'] ?>">Editar</a>
                <a href="<?= url('clientes/excluir') ?>&id=<?= $c['id'] ?>" class="excluir js-excluir"
                   data-msg="Excluir o cliente <?= e($c['nome']) ?>?">Excluir</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
