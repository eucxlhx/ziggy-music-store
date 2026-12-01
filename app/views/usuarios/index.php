<div class="acoes-topo">
    <span class="cinza">Pessoas que acessam o painel</span>
    <a href="<?= url('usuarios/novo') ?>" class="btn">+ Novo usuário</a>
</div>

<table class="tabela">
    <thead>
        <tr>
            <th>Nome</th>
            <th>E-mail</th>
            <th>Nível</th>
            <th>Criado em</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($usuarios as $u): ?>
        <tr>
            <td><?= e($u['nome']) ?></td>
            <td><?= e($u['email']) ?></td>
            <td><?= $u['nivel'] ?></td>
            <td><?= dataBr($u['created_at']) ?></td>
            <td class="col-acoes">
                <a href="<?= url('usuarios/editar') ?>&id=<?= $u['id'] ?>">Editar</a>
                <?php if ($u['id'] != $_SESSION['usuario_id']): ?>
                    <a href="<?= url('usuarios/excluir') ?>&id=<?= $u['id'] ?>" class="excluir js-excluir"
                       data-msg="Excluir o usuário <?= e($u['nome']) ?>?">Excluir</a>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
