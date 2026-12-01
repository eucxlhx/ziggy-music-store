<div class="acoes-topo">
    <a href="<?= url('fornecedores/novo') ?>" class="btn">+ Novo fornecedor</a>
</div>

<table class="tabela">
    <thead>
        <tr>
            <th>Nome</th>
            <th>CNPJ</th>
            <th>Telefone</th>
            <th>E-mail</th>
            <th>Cidade</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($fornecedores as $f): ?>
        <tr>
            <td><?= e($f['nome']) ?></td>
            <td><?= e($f['cnpj']) ?></td>
            <td><?= e($f['telefone']) ?></td>
            <td><?= e($f['email']) ?></td>
            <td><?= e($f['cidade']) ?></td>
            <td class="col-acoes">
                <a href="<?= url('fornecedores/editar') ?>&id=<?= $f['id'] ?>">Editar</a>
                <a href="<?= url('fornecedores/excluir') ?>&id=<?= $f['id'] ?>" class="excluir js-excluir"
                   data-msg="Excluir o fornecedor <?= e($f['nome']) ?>?">Excluir</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
