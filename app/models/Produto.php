<?php

class Produto extends Model
{
    public const KITS = ['Glam'=>[4,6,10,19], 'Punk'=>[5,6,10,22], 'Blues'=>[17,18,20], 'Metal'=>[16,18,21,22]];
    public ?int $id = null;
    public int $categoria_id = 0;
    public ?int $fornecedor_id = null;
    public string $nome = '';
    public string $marca = '';
    public string $descricao = '';
    public float $preco = 0;
    public int $estoque = 0;
    public string $imagem = '';
    public int $destaque = 0;

    public function __construct(array $dados = [])
    {
        parent::__construct();
        $this->id            = isset($dados['id']) ? (int) $dados['id'] : null;
        $this->categoria_id  = (int) ($dados['categoria_id'] ?? 0);
        $this->fornecedor_id = !empty($dados['fornecedor_id']) ? (int) $dados['fornecedor_id'] : null;
        $this->nome          = trim($dados['nome'] ?? '');
        $this->marca         = trim($dados['marca'] ?? '');
        $this->descricao     = trim($dados['descricao'] ?? '');
        $this->preco         = (float) str_replace(',', '.', $dados['preco'] ?? 0);
        $this->estoque       = (int) ($dados['estoque'] ?? 0);
        $this->imagem        = $dados['imagem'] ?? '';
        $this->destaque      = !empty($dados['destaque']) ? 1 : 0;
    }

    /**
     * Lista produtos com o nome da categoria e do fornecedor.
     * $busca e $categoriaId sao opcionais (usados na loja e no painel)
     */
    public function listar(string $busca = '', int $categoriaId = 0): array
    {
        $sql = "SELECT p.*, c.nome AS categoria, f.nome AS fornecedor, p.id IN (SELECT lider.produto_id FROM (SELECT i.produto_id FROM itens_pedido i JOIN pedidos v ON v.id=i.pedido_id WHERE v.status IN ('pago','enviado','entregue') GROUP BY i.produto_id ORDER BY SUM(i.quantidade) DESC,i.produto_id LIMIT 3) lider) AS popular
                FROM produtos p
                INNER JOIN categorias c ON c.id = p.categoria_id
                LEFT JOIN fornecedores f ON f.id = p.fornecedor_id
                WHERE 1 = 1";
        $params = [];

        if ($busca !== '') {
            $sql .= " AND (p.nome LIKE :busca OR p.marca LIKE :busca2)";
            $params[':busca']  = '%' . $busca . '%';
            $params[':busca2'] = '%' . $busca . '%';
        }
        if ($categoriaId > 0) {
            $sql .= " AND p.categoria_id = :cat";
            $params[':cat'] = $categoriaId;
        }

        $sql .= " ORDER BY p.nome";

        $sth = $this->db->prepare($sql);
        $sth->execute($params);
        return $sth->fetchAll();
    }

    public function listarDestaques(int $limite = 4): array
    {
        $sth = $this->db->prepare(
            "SELECT p.*, c.nome AS categoria FROM produtos p
             INNER JOIN categorias c ON c.id = p.categoria_id
             WHERE p.destaque = 1
             ORDER BY p.updated_at DESC, p.id ASC LIMIT :lim"
        );
        $sth->bindValue(':lim', $limite, PDO::PARAM_INT);
        $sth->execute();
        return $sth->fetchAll();
    }

    public function buscarPorId(int $id): array|false
    {
        $sth = $this->db->prepare(
            "SELECT p.*, c.nome AS categoria, f.nome AS fornecedor
             FROM produtos p
             INNER JOIN categorias c ON c.id = p.categoria_id
             LEFT JOIN fornecedores f ON f.id = p.fornecedor_id
             WHERE p.id = :id"
        );
        $sth->bindValue(':id', $id, PDO::PARAM_INT);
        $sth->execute();
        return $sth->fetch();
    }

    public function cadastrar(): bool
    {
        $sth = $this->db->prepare(
            "INSERT INTO produtos (categoria_id, fornecedor_id, nome, marca, descricao, preco, estoque, imagem, destaque)
             VALUES (:categoria_id, :fornecedor_id, :nome, :marca, :descricao, :preco, :estoque, :imagem, :destaque)"
        );
        return $sth->execute($this->parametros());
    }

    public function editar(): bool
    {
        $sth = $this->db->prepare(
            "UPDATE produtos SET
                categoria_id = :categoria_id,
                fornecedor_id = :fornecedor_id,
                nome = :nome,
                marca = :marca,
                descricao = :descricao,
                preco = :preco,
                estoque = :estoque,
                imagem = :imagem,
                destaque = :destaque
             WHERE id = :id"
        );
        $params = $this->parametros();
        $params[':id'] = $this->id;
        return $sth->execute($params);
    }

    public function excluir(): bool
    {
        $sth = $this->db->prepare("DELETE FROM produtos WHERE id = :id");
        $sth->bindValue(':id', $this->id, PDO::PARAM_INT);
        return $sth->execute();
    }

    // produto que ja apareceu em pedido nao pode ser apagado (perderia o historico)
    public function temPedidos(int $id): bool
    {
        $sth = $this->db->prepare("SELECT COUNT(*) FROM itens_pedido WHERE produto_id = :id");
        $sth->bindValue(':id', $id, PDO::PARAM_INT);
        $sth->execute();
        return $sth->fetchColumn() > 0;
    }

    // ----- controle de estoque -----

    public function baixarEstoque(int $id, int $qtd): void
    {
        $sth = $this->db->prepare("UPDATE produtos SET estoque = estoque - :qtd WHERE id = :id");
        $sth->execute([':qtd' => $qtd, ':id' => $id]);
    }

    public function devolverEstoque(int $id, int $qtd): void
    {
        $sth = $this->db->prepare("UPDATE produtos SET estoque = estoque + :qtd WHERE id = :id");
        $sth->execute([':qtd' => $qtd, ':id' => $id]);
    }

    public function estoqueBaixo(int $limite = 3): array
    {
        $sth = $this->db->prepare("SELECT id, nome, estoque FROM produtos WHERE estoque <= :lim ORDER BY estoque, nome");
        $sth->bindValue(':lim', $limite, PDO::PARAM_INT);
        $sth->execute();
        return $sth->fetchAll();
    }

    public function contar(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM produtos")->fetchColumn();
    }

    private function parametros(): array
    {
        return [
            ':categoria_id'  => $this->categoria_id,
            ':fornecedor_id' => $this->fornecedor_id,
            ':nome'          => $this->nome,
            ':marca'         => $this->marca,
            ':descricao'     => $this->descricao,
            ':preco'         => $this->preco,
            ':estoque'       => $this->estoque,
            ':imagem'        => $this->imagem,
            ':destaque'      => $this->destaque,
        ];
    }
}
