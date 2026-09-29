<?php
/**
 * Conexão PDO compartilhada. Todo Controller acessa via $this->db().
 * As credenciais ficam aqui, num só lugar.
 */

function getConexao(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $host     = "localhost";
        $db_name  = "expedicao_db";
        $username = "root";
        $password = "";

        try {
            $pdo = new PDO(
                "mysql:host=$host;dbname=$db_name;charset=utf8mb4",
                $username,
                $password
            );
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            http_response_code(500);
            die("Erro ao conectar ao banco: " . $e->getMessage());
        }
    }

    return $pdo;
}