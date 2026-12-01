<?php

class Usuario extends Model
{
    public ?int $id = null;
    public string $nome = '';
    public string $email = '';
    public string $senha = '';
    public string $nivel = 'funcionario';

    public function __construct(array $dados = [])
    {
        parent::__construct();
        $this->id    = isset($dados['id']) ? (int) $dados['id'] : null;
        $this->nome  = trim($dados['nome'] ?? '');
        $this->email = strtolower(trim($dados['email'] ?? ''));
        $this->senha = $dados['senha'] ?? '';
        $this->nivel = ($dados['nivel'] ?? '') === 'admin' ? 'admin' : 'funcionario';
    }

    public function listar(): array
    {
        return $this->db->query("SELECT id, nome, email, nivel, created_at FROM usuarios ORDER BY nome")->fetchAll();
    }

    public function buscarPorId(int $id): array|false
    {
        $sth = $this->db->prepare("SELECT id, nome, email, nivel, created_at FROM usuarios WHERE id = :id");
        $sth->bindValue(':id', $id, PDO::PARAM_INT);
        $sth->execute();
        return $sth->fetch();
    }

    public function cadastrar(): bool
    {
        $sth = $this->db->prepare(
            "INSERT INTO usuarios (nome, email, senha, nivel) VALUES (:nome, :email, :senha, :nivel)"
        );
        return $sth->execute([
            ':nome'  => $this->nome,
            ':email' => $this->email,
            ':senha' => password_hash($this->senha, PASSWORD_DEFAULT),
            ':nivel' => $this->nivel,
        ]);
    }

    public function editar(): bool
    {
        $sql = "UPDATE usuarios SET nome = :nome, email = :email, nivel = :nivel";
        $params = [
            ':nome'  => $this->nome,
            ':email' => $this->email,
            ':nivel' => $this->nivel,
            ':id'    => $this->id,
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
        $sth = $this->db->prepare("DELETE FROM usuarios WHERE id = :id");
        $sth->bindValue(':id', $this->id, PDO::PARAM_INT);
        return $sth->execute();
    }

    public function emailExiste(string $email, ?int $ignorarId = null): bool
    {
        $sth = $this->db->prepare("SELECT COUNT(*) FROM usuarios WHERE email = :email AND id <> :id");
        $sth->execute([':email' => strtolower($email), ':id' => $ignorarId ?? 0]);
        return $sth->fetchColumn() > 0;
    }

    public function autenticar(string $email, string $senha): array|false
    {
        $sth = $this->db->prepare("SELECT * FROM usuarios WHERE email = :email");
        $sth->execute([':email' => strtolower(trim($email))]);
        $usuario = $sth->fetch();

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            return $usuario;
        }
        return false;
    }
}
