<?php

class Categoria extends Model
{
    public ?int $id = null;
    public string $nome = '';
    public string $descricao = '';

    public function __construct(array $dados = [])
    {
        parent::__construct();
        $this->id        = isset($dados['id']) ? (int) $dados['id'] : null;
        $this->nome      = trim($dados['nome'] ?? '');
        $this->descricao = trim($dados['descricao'] ?? '');
    }

    // lista as categorias com a quantidade de produtos de cada uma
    public function listar(): array
    {
        $sql = "SELECT c.*, COUNT(p.id) AS total_produtos
                FROM categorias c
                LEFT JOIN produtos p ON p.categoria_id = c.id
                GROUP BY c.id
                ORDER BY c.nome";
        return $this->db->query($sql)->fetchAll();
    }

    public function buscarPorId(int $id): array|false
    {
        $sth = $this->db->prepare("SELECT * FROM categorias WHERE id = :id");
        $sth->bindValue(':id', $id, PDO::PARAM_INT);
        $sth->execute();
        return $sth->fetch();
    }

    public function cadastrar(): bool
    {
        $sth = $this->db->prepare("INSERT INTO categorias (nome, descricao) VALUES (:nome, :descricao)");
        $sth->bindValue(':nome', $this->nome);
        $sth->bindValue(':descricao', $this->descricao);
        return $sth->execute();
    }

    public function editar(): bool
    {
        $sth = $this->db->prepare("UPDATE categorias SET nome = :nome, descricao = :descricao WHERE id = :id");
        $sth->bindValue(':nome', $this->nome);
        $sth->bindValue(':descricao', $this->descricao);
        $sth->bindValue(':id', $this->id, PDO::PARAM_INT);
        return $sth->execute();
    }

    public function excluir(): bool
    {
        $sth = $this->db->prepare("DELETE FROM categorias WHERE id = :id");
        $sth->bindValue(':id', $this->id, PDO::PARAM_INT);
        return $sth->execute();
    }

    // regra: nao pode apagar categoria que ainda tem produto
    public function temProdutos(int $id): bool
    {
        $sth = $this->db->prepare("SELECT COUNT(*) FROM produtos WHERE categoria_id = :id");
        $sth->bindValue(':id', $id, PDO::PARAM_INT);
        $sth->execute();
        return $sth->fetchColumn() > 0;
    }

    public function nomeExiste(string $nome, ?int $ignorarId = null): bool
    {
        $sth = $this->db->prepare("SELECT COUNT(*) FROM categorias WHERE nome = :nome AND id <> :id");
        $sth->bindValue(':nome', $nome);
        $sth->bindValue(':id', $ignorarId ?? 0, PDO::PARAM_INT);
        $sth->execute();
        return $sth->fetchColumn() > 0;
    }
}
