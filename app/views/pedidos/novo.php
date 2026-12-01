<?php if ($erro): ?>
    <div class="alerta alerta-erro"><?= e($erro) ?></div>
<?php endif; ?>

<p class="cinza">Use essa tela para lançar venda feita no balcão ou por telefone. O estoque é baixado ao salvar.</p>

<form method="post" action="<?= url('pedidos/salvarNovo') ?>" class="formulario" id="form-pedido">
    <div class="linha">
        <label>Cliente *
            <select name="cliente_id" required>
                <option value="">Selecione...</option>
                <?php foreach ($clientes as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= e($c['nome']) ?> (<?= e($c['email']) ?>)</option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Status
            <select name="status">
                <option value="pendente">Pendente</option>
                <option value="pago">Pago</option>
                <option value="enviado">Enviado</option>
                <option value="entregue">Entregue</option>
            </select>
        </label>
    </div>

    <h3>Itens</h3>
    <table class="tabela" id="tabela-itens">
        <thead>
            <tr><th>Produto</th><th style="width:110px">Qtd.</th><th style="width:130px">Subtotal</th><th style="width:60px"></th></tr>
        </thead>
        <tbody>
            <tr class="linha-item">
                <td>
                    <select name="produto_id[]" class="sel-produto">
                        <option value="" data-preco="0">Selecione...</option>
                        <?php foreach ($produtos as $p): ?>
                            <option value="<?= $p['id'] ?>" data-preco="<?= $p['preco'] ?>" <?= $p['estoque'] <= 0 ? 'disabled' : '' ?>>
                                <?= e($p['nome']) ?> - <?= dinheiro($p['preco']) ?> (estoque: <?= $p['estoque'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>
                <td><input type="number" name="quantidade[]" value="1" min="1" class="qtd-item"></td>
                <td class="subtotal-item">R$ 0,00</td>
                <td><button type="button" class="btn-x" title="Remover item">x</button></td>
            </tr>
        </tbody>
    </table>
    <button type="button" class="btn btn-cinza" id="add-item">+ Adicionar outro produto</button>

    <p class="total-pedido">Total: <b id="total-pedido">R$ 0,00</b></p>

    <label>Observação
        <input type="text" name="observacao" maxlength="255">
    </label>

    <div class="botoes">
        <button type="submit" class="btn">Salvar pedido</button>
        <a href="<?= url('pedidos/index') ?>" class="btn btn-cinza">Cancelar</a>
    </div>
</form>
