<?php

// Classe base dos models, so serve pra todos terem acesso ao banco
abstract class Model
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Conexao::getConexao();
    }
}
