<?php
class Anuncio extends Model
{
    public function listar(int $cliente, bool $painel): array
    {
        $sql = 'SELECT a.*, c.email FROM anuncios a JOIN clientes c ON c.id=a.cliente_id';
        $consulta = $this->db->prepare($sql . ($painel ? '' : " WHERE a.status='publicado' OR a.cliente_id=?") . ' ORDER BY a.id DESC');
        $consulta->execute($painel ? [] : [$cliente]);
        return $consulta->fetchAll();
    }

    public function doCliente(int $id, int $cliente): array|false
    {
        $q=$this->db->prepare('SELECT * FROM anuncios WHERE id=? AND cliente_id=?');
        $q->execute([$id,$cliente]);
        return $q->fetch();
    }

    public function salvar(int $id, int $cliente, array $dados): void
    {
        if ($id) {
            $q=$this->db->prepare("UPDATE anuncios SET nome=?,preco=?,estado=?,historia=?,imagem=?,status='pendente' WHERE id=? AND cliente_id=? AND status<>'vendido'");
            $q->execute([...$dados,$id,$cliente]);
        } else {
            $q=$this->db->prepare('INSERT INTO anuncios(nome,preco,estado,historia,imagem,cliente_id) VALUES(?,?,?,?,?,?)');
            $q->execute([...$dados,$cliente]);
        }
    }

    public function decidir(int $id,string $status,int $cliente): void
    {
        if ($status==='vendido') {
            $q=$this->db->prepare("UPDATE anuncios SET status='vendido' WHERE id=? AND cliente_id=? AND status='publicado'");
            $q->execute([$id,$cliente]);
        } else {
            $q=$this->db->prepare("UPDATE anuncios SET status=? WHERE id=? AND status='pendente'");
            $q->execute([$status,$id]);
        }
    }
}
