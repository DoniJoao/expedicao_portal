<?php
/**
 * Conexão PDO compartilhada. Todo Controller acessa via $this->db().
 * As credenciais vêm de database.local.php (fora do Git).
 */

function getConexao(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $arquivoLocal = __DIR__ . '/database.local.php';

        if (!file_exists($arquivoLocal)) {
            http_response_code(500);
            die('Configuração ausente: copie database.example.php para database.local.php e preencha as credenciais.');
        }

        $cfg = require $arquivoLocal;

        try {
            $pdo = new PDO(
                "mysql:host={$cfg['host']};dbname={$cfg['db_name']};charset=utf8mb4",
                $cfg['username'],
                $cfg['password']
            );
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            http_response_code(500);
            die('Erro ao conectar ao banco de dados.');
        }
    }

    return $pdo;
}