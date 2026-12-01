<?php

class Conexao
{
    // guarda a conexao pra nao abrir uma nova toda hora
    private static ?PDO $pdo = null;

    public static function getConexao(): PDO
    {
        if (self::$pdo === null) {
            try {
                self::$pdo = new PDO(
                    'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                    DB_USER,
                    DB_PASS,
                    [
                        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    ]
                );
            } catch (PDOException $e) {
                die('<h3>Erro ao conectar no banco</h3><p>' . $e->getMessage() . '</p>'
                    . '<p>Confira se o MySQL do XAMPP esta ligado e se o banco <b>' . DB_NAME . '</b> foi importado.</p>');
            }
        }
        return self::$pdo;
    }
}
