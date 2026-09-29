<?php
/**
 * Model de Usuário. Espera receber a conexão PDO no construtor.
 */

class Usuario
{
    private PDO $conn;
    private string $table = "usuarios";

    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }

    /**
     * Busca usuário pelo e-mail (usado no login).
     * Retorna os dados do usuário ou false.
     */
    public function buscarPorEmail(string $email)
    {
        $sql = "SELECT id, nome, email, senha, funcao 
                FROM {$this->table} 
                WHERE email = :email 
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        return $stmt->fetch();
    }

    /**
     * Busca usuário pelo ID.
     */
    public function buscarPorId(int $id)
    {
        $sql = "SELECT id, nome, email, senha, funcao 
                FROM {$this->table} 
                WHERE id = :id 
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch();
    }

    /**
     * Atualiza a senha (espera o hash já pronto).
     */
    public function atualizarSenha(int $id, string $senha_hash): bool
    {
        $sql = "UPDATE {$this->table} 
                SET senha = :senha 
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':senha', $senha_hash);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }
}