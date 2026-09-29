<?php
/**
 * Helper de autenticação. Responsável por checar sessão e permissões.
 */

class Auth
{
    /**
     * Exige que o usuário esteja logado.
     * Se $funcoesPermitidas for passado, também verifica a função.
     */
    public static function exigirLogin(array $funcoesPermitidas = []): void
    {
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: /expedicao_portal/index.php?pagina=login&erro=login');
            exit;
        }

        if (!empty($funcoesPermitidas)) {
            $funcao = $_SESSION['usuario_funcao'] ?? '';
            if (!in_array($funcao, $funcoesPermitidas, true)) {
                http_response_code(403);
                die('Acesso negado. Sua função não permite acessar esta página.');
            }
        }
    }

    /**
     * Está logado?
     */
    public static function logado(): bool
    {
        return isset($_SESSION['usuario_id']);
    }

    /**
     * Dados do usuário logado (ou null).
     */
    public static function usuario(): ?array
    {
        if (!self::logado()) {
            return null;
        }
        return [
            'id'     => $_SESSION['usuario_id'],
            'nome'   => $_SESSION['usuario_nome']   ?? '',
            'email'  => $_SESSION['usuario_email']  ?? '',
            'funcao' => $_SESSION['usuario_funcao'] ?? '',
        ];
    }

    /**
     * Grava os dados do usuário na sessão.
     */
    public static function logar(array $usuario): void
    {
        $_SESSION['usuario_id']     = (int)$usuario['id'];
        $_SESSION['usuario_nome']   = $usuario['nome'];
        $_SESSION['usuario_email']  = $usuario['email'];
        $_SESSION['usuario_funcao'] = $usuario['funcao'];
    }

    /**
     * Encerra a sessão.
     */
    public static function deslogar(): void
    {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }
}