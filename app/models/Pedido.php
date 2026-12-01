<?php

class Pedido extends Model
{
    public const STATUS = ['pendente', 'pago', 'enviado', 'entregue', 'cancelado'];

    public ?int $id = null;
    public int $cliente_id = 0;
    public string $status = 'pendente';
    public string $observacao = '';
    // cada item: ['produto_id' => x, 'quantidade' => y]
    public array $itens = [];

    public function __construct(array $dados = [])
    {
        parent::__construct();
        $this->id         = isset($dados['id']) ? (int) $dados['id'] : null;
        $this->cliente_id = (int) ($dados['cliente_id'] ?? 0);
        $this->status     = in_array($dados['status'] ?? '', self::STATUS) ? $dados['status'] : 'pendente';
        $this->observacao = trim($dados['observacao'] ?? '');
        $this->itens      = $dados['itens'] ?? [];
    }

    public function listar(string $status = ''): array
    {
        $sql = "SELECT p.*, c.nome AS cliente
                FROM pedidos p
                INNER JOIN clientes c ON c.id = p.cliente_id";
        $params = [];
        if ($status !== '') {
            $sql .= " WHERE p.status = :status";
            $params[':status'] = $status;
        }
        $sql .= " ORDER BY p.data_pedido DESC";

        $sth = $this->db->prepare($sql);
        $sth->execute($params);
        return $sth->fetchAll();
    }

    public function listarPorCliente(int $clienteId): array
    {
        $sth = $this->db->prepare("SELECT * FROM pedidos WHERE cliente_id = :id ORDER BY data_pedido DESC");
        $sth->execute([':id' => $clienteId]);
        return $sth->fetchAll();
    }

    public function buscarPorId(int $id): array|false
    {
        $sth = $this->db->prepare(
            "SELECT p.*, c.nome AS cliente, c.email AS cliente_email, c.telefone AS cliente_telefone
             FROM pedidos p
             INNER JOIN clientes c ON c.id = p.cliente_id
             WHERE p.id = :id"
        );
        $sth->execute([':id' => $id]);
        return $sth->fetch();
    }

    public function buscarItens(int $pedidoId): array
    {
        $sth = $this->db->prepare(
            "SELECT i.*, pr.nome AS produto, (i.quantidade * i.preco_unitario) AS subtotal
             FROM itens_pedido i
             INNER JOIN produtos pr ON pr.id = i.produto_id
             WHERE i.pedido_id = :id"
        );
        $sth->execute([':id' => $pedidoId]);
        return $sth->fetchAll();
    }

    /**
     * Grava o pedido e os itens. Usa transacao porque se der erro no meio
     * (ex: falta estoque) nada pode ficar salvo pela metade.
     * Lanca Exception com a mensagem do problema.
     */
    public function cadastrar(): int
    {
        if (empty($this->itens)) {
            throw new Exception('O pedido precisa ter pelo menos um produto.');
        }

        $produtoModel = new Produto();

        try {
            $this->db->beginTransaction();

            $sth = $this->db->prepare(
                "INSERT INTO pedidos (cliente_id, status, observacao, total) VALUES (:cliente, :status, :obs, 0)"
            );
            $sth->execute([':cliente' => $this->cliente_id, ':status' => $this->status, ':obs' => $this->observacao]);
            $pedidoId = (int) $this->db->lastInsertId();

            $total = 0;
            $insereItem = $this->db->prepare(
                "INSERT INTO itens_pedido (pedido_id, produto_id, quantidade, preco_unitario)
                 VALUES (:pedido, :produto, :qtd, :preco)"
            );

            foreach ($this->itens as $item) {
                $qtd = (int) $item['quantidade'];
                if ($qtd <= 0) continue;

                // FOR UPDATE trava a linha do produto ate o commit
                $busca = $this->db->prepare("SELECT nome, preco, estoque FROM produtos WHERE id = :id FOR UPDATE");
                $busca->execute([':id' => $item['produto_id']]);
                $produto = $busca->fetch();

                if (!$produto) {
                    throw new Exception('Produto não encontrado.');
                }
                if ($produto['estoque'] < $qtd) {
                    throw new Exception('Estoque insuficiente para "' . $produto['nome'] . '" (disponível: ' . $produto['estoque'] . ').');
                }

                $insereItem->execute([
                    ':pedido'  => $pedidoId,
                    ':produto' => $item['produto_id'],
                    ':qtd'     => $qtd,
                    ':preco'   => $produto['preco'],
                ]);

                $produtoModel->baixarEstoque((int) $item['produto_id'], $qtd);
                $total += $produto['preco'] * $qtd;
            }

            if ($total == 0) {
                throw new Exception('O pedido precisa ter pelo menos um produto.');
            }

            $this->db->prepare("UPDATE pedidos SET total = :total WHERE id = :id")
                     ->execute([':total' => $total, ':id' => $pedidoId]);

            $this->db->commit();
            $this->id = $pedidoId;
            return $pedidoId;

        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    /**
     * No editar so muda status e observacao.
     * Se cancelar, o estoque dos itens volta. Pedido cancelado nao pode ser reaberto.
     */
    public function editar(): bool
    {
        $atual = $this->buscarPorId($this->id);
        if (!$atual) {
            throw new Exception('Pedido não encontrado.');
        }
        if ($atual['status'] === 'cancelado' && $this->status !== 'cancelado') {
            throw new Exception('Pedido cancelado não pode ser reaberto. Faça um pedido novo.');
        }

        $this->db->beginTransaction();

        if ($this->status === 'cancelado' && $atual['status'] !== 'cancelado') {
            $this->devolverItensAoEstoque($this->id);
        }

        $sth = $this->db->prepare("UPDATE pedidos SET status = :status, observacao = :obs WHERE id = :id");
        $sth->execute([':status' => $this->status, ':obs' => $this->observacao, ':id' => $this->id]);

        return $this->db->commit();
    }

    public function excluir(): bool
    {
        $atual = $this->buscarPorId($this->id);
        if (!$atual) return false;

        $this->db->beginTransaction();

        // se o pedido ainda estava valendo, os produtos voltam pro estoque
        if ($atual['status'] !== 'cancelado') {
            $this->devolverItensAoEstoque($this->id);
        }
        // itens_pedido sao apagados junto (ON DELETE CASCADE)
        $this->db->prepare("DELETE FROM pedidos WHERE id = :id")->execute([':id' => $this->id]);

        return $this->db->commit();
    }

    private function devolverItensAoEstoque(int $pedidoId): void
    {
        $produtoModel = new Produto();
        foreach ($this->buscarItens($pedidoId) as $item) {
            $produtoModel->devolverEstoque((int) $item['produto_id'], (int) $item['quantidade']);
        }
    }

    // ----- numeros pro dashboard / relatorio -----

    public function contar(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM pedidos")->fetchColumn();
    }

    public function totalVendido(): float
    {
        return (float) $this->db->query("SELECT COALESCE(SUM(total),0) FROM pedidos WHERE status <> 'cancelado'")->fetchColumn();
    }

    public function contarPorStatus(): array
    {
        $linhas = $this->db->query("SELECT status, COUNT(*) AS qtd FROM pedidos GROUP BY status")->fetchAll();
        $resultado = array_fill_keys(self::STATUS, 0);
        foreach ($linhas as $l) {
            $resultado[$l['status']] = (int) $l['qtd'];
        }
        return $resultado;
    }

    public function vendasPorMes(int $meses = 6): array
    {
        $sth = $this->db->prepare(
            "SELECT DATE_FORMAT(data_pedido, '%m/%Y') AS mes,
                    COUNT(*) AS qtd,
                    SUM(total) AS valor
             FROM pedidos
             WHERE status <> 'cancelado'
             GROUP BY DATE_FORMAT(data_pedido, '%Y-%m'), DATE_FORMAT(data_pedido, '%m/%Y')
             ORDER BY DATE_FORMAT(data_pedido, '%Y-%m') DESC
             LIMIT :lim"
        );
        $sth->bindValue(':lim', $meses, PDO::PARAM_INT);
        $sth->execute();
        return $sth->fetchAll();
    }

    public function maisVendidos(int $limite = 5): array
    {
        $sth = $this->db->prepare(
            "SELECT pr.nome, SUM(i.quantidade) AS qtd, SUM(i.quantidade * i.preco_unitario) AS valor
             FROM itens_pedido i
             INNER JOIN pedidos p ON p.id = i.pedido_id
             INNER JOIN produtos pr ON pr.id = i.produto_id
             WHERE p.status <> 'cancelado'
             GROUP BY pr.id, pr.nome
             ORDER BY qtd DESC, valor DESC
             LIMIT :lim"
        );
        $sth->bindValue(':lim', $limite, PDO::PARAM_INT);
        $sth->execute();
        return $sth->fetchAll();
    }
}
