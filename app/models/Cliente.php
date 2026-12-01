<?php

class Cliente extends Model
{
    public ?int $id = null;
    public string $nome = '';
    public string $email = '';
    public string $telefone = '';
    public string $cidade = '';
    public string $senha = '';  // senha digitada (sem hash)

    public function __construct(array $dados = [])
    {
        parent::__construct();
        $this->id       = isset($dados['id']) ? (int) $dados['id'] : null;
        $this->nome     = trim($dados['nome'] ?? '');
        $this->email    = strtolower(trim($dados['email'] ?? ''));
        $this->telefone = trim($dados['telefone'] ?? '');
        $this->cidade   = trim($dados['cidade'] ?? '');
        $this->senha    = $dados['senha'] ?? '';
    }

    public function listar(): array
    {
        $sql = "SELECT c.id, c.nome, c.email, c.telefone, c.cidade, c.created_at,
                       COUNT(p.id) AS qtd_pedidos
                FROM clientes c
                LEFT JOIN pedidos p ON p.cliente_id = c.id
                GROUP BY c.id
                ORDER BY c.nome";
        return $this->db->query($sql)->fetchAll();
    }

    public function buscarPorId(int $id): array|false
    {
        $sth = $this->db->prepare("SELECT id, nome, email, telefone, cidade, created_at FROM clientes WHERE id = :id");
        $sth->bindValue(':id', $id, PDO::PARAM_INT);
        $sth->execute();
        return $sth->fetch();
    }

    public function cadastrar(): bool
    {
        $sth = $this->db->prepare(
            "INSERT INTO clientes (nome, email, telefone, cidade, senha)
             VALUES (:nome, :email, :telefone, :cidade, :senha)"
        );
        $ok = $sth->execute([
            ':nome'     => $this->nome,
            ':email'    => $this->email,
            ':telefone' => $this->telefone,
            ':cidade'   => $this->cidade,
            ':senha'    => password_hash($this->senha, PASSWORD_DEFAULT),
        ]);
        if ($ok) {
            $this->id = (int) $this->db->lastInsertId();
        }
        return $ok;
    }

    // se a senha vier vazia mantem a antiga
    public function editar(): bool
    {
        $sql = "UPDATE clientes SET nome = :nome, email = :email, telefone = :telefone, cidade = :cidade";
        $params = [
            ':nome'     => $this->nome,
            ':email'    => $this->email,
            ':telefone' => $this->telefone,
            ':cidade'   => $this->cidade,
            ':id'       => $this->id,
        ];
        if ($this->senha !== '') {
            $sql .= ", senha = :senha";
            $params[':senha'] = password_hash($this->senha, PASSWORD_DEFAULT);
        }
        $sql .= " WHERE id = :id";

        return $this->db->prepare($sql)->execute($params);
    }

    public function excluir(): bool
    {
        $sth = $this->db->prepare("DELETE FROM clientes WHERE id = :id");
        $sth->bindValue(':id', $this->id, PDO::PARAM_INT);
        return $sth->execute();
    }

    public function temPedidos(int $id): bool
    {
        $sth = $this->db->prepare("SELECT COUNT(*) FROM pedidos WHERE cliente_id = :id");
        $sth->bindValue(':id', $id, PDO::PARAM_INT);
        $sth->execute();
        return $sth->fetchColumn() > 0;
    }

    public function emailExiste(string $email, ?int $ignorarId = null): bool
    {
        $sth = $this->db->prepare("SELECT COUNT(*) FROM clientes WHERE email = :email AND id <> :id");
        $sth->execute([':email' => strtolower($email), ':id' => $ignorarId ?? 0]);
        return $sth->fetchColumn() > 0;
    }

    // retorna os dados do cliente se email e senha baterem, senao false
    public function autenticar(string $email, string $senha): array|false
    {
        $sth = $this->db->prepare("SELECT * FROM clientes WHERE email = :email");
        $sth->execute([':email' => strtolower(trim($email))]);
        $cliente = $sth->fetch();

        if ($cliente && password_verify($senha, $cliente['senha'])) {
            return $cliente;
        }
        return false;
    }

    public function contar(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM clientes")->fetchColumn();
    }
}
