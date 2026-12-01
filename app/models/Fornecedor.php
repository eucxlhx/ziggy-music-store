<?php

class Fornecedor extends Model
{
    public ?int $id = null;
    public string $nome = '';
    public string $cnpj = '';
    public string $telefone = '';
    public string $email = '';
    public string $cidade = '';

    public function __construct(array $dados = [])
    {
        parent::__construct();
        $this->id       = isset($dados['id']) ? (int) $dados['id'] : null;
        $this->nome     = trim($dados['nome'] ?? '');
        $this->cnpj     = trim($dados['cnpj'] ?? '');
        $this->telefone = trim($dados['telefone'] ?? '');
        $this->email    = trim($dados['email'] ?? '');
        $this->cidade   = trim($dados['cidade'] ?? '');
    }

    public function listar(): array
    {
        return $this->db->query("SELECT * FROM fornecedores ORDER BY nome")->fetchAll();
    }

    public function buscarPorId(int $id): array|false
    {
        $sth = $this->db->prepare("SELECT * FROM fornecedores WHERE id = :id");
        $sth->bindValue(':id', $id, PDO::PARAM_INT);
        $sth->execute();
        return $sth->fetch();
    }

    public function cadastrar(): bool
    {
        $sth = $this->db->prepare(
            "INSERT INTO fornecedores (nome, cnpj, telefone, email, cidade)
             VALUES (:nome, :cnpj, :telefone, :email, :cidade)"
        );
        return $sth->execute($this->parametros());
    }

    public function editar(): bool
    {
        $sth = $this->db->prepare(
            "UPDATE fornecedores
             SET nome = :nome, cnpj = :cnpj, telefone = :telefone, email = :email, cidade = :cidade
             WHERE id = :id"
        );
        $params = $this->parametros();
        $params[':id'] = $this->id;
        return $sth->execute($params);
    }

    // os produtos desse fornecedor ficam com fornecedor_id NULL (ON DELETE SET NULL no banco)
    public function excluir(): bool
    {
        $sth = $this->db->prepare("DELETE FROM fornecedores WHERE id = :id");
        $sth->bindValue(':id', $this->id, PDO::PARAM_INT);
        return $sth->execute();
    }

    public function cnpjExiste(string $cnpj, ?int $ignorarId = null): bool
    {
        $sth = $this->db->prepare("SELECT COUNT(*) FROM fornecedores WHERE cnpj = :cnpj AND id <> :id");
        $sth->execute([':cnpj' => $cnpj, ':id' => $ignorarId ?? 0]);
        return $sth->fetchColumn() > 0;
    }

    private function parametros(): array
    {
        return [
            ':nome'     => $this->nome,
            ':cnpj'     => $this->cnpj,
            ':telefone' => $this->telefone,
            ':email'    => $this->email,
            ':cidade'   => $this->cidade,
        ];
    }
}
