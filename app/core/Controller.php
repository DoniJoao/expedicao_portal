<?php
/**
 * Classe base de todos os controllers.
 * Fornece atalhos pra acesso ao banco, renderização de view,
 * detecção de POST, redirecionamento e resposta JSON.
 */

abstract class Controller
{
    /**
     * Retorna a conexão PDO (singleton, definida em database.php).
     */
    protected function db(): PDO
    {
        return getConexao();
    }

    /**
     * Renderiza uma view.
     *
     * @param string $nome   Caminho relativo em app/views/pages/, sem .php
     *                       Ex: 'dashboard' ou 'pedidos/listar'
     * @param array  $dados  Variáveis que ficam disponíveis na view
     */
    protected function view(string $nome, array $dados = []): void
    {
        extract($dados);
        require __DIR__ . '/../views/partials/header.php';
        require __DIR__ . '/../views/partials/nav.php';
        require __DIR__ . '/../views/pages/' . $nome . '.php';
        require __DIR__ . '/../views/partials/footer.php';
    }

    /**
     * True se a requisição atual é POST.
     */
    protected function ehPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    /**
     * Redireciona pra uma rota do portal.
     * Ex: $this->redirecionar('dashboard');
     */
    protected function redirecionar(string $pagina, array $params = []): void
    {
        $query = http_build_query(array_merge(['pagina' => $pagina], $params));
        header('Location: /expedicao_portal/index.php?' . $query);
        exit;
    }

    /**
     * Responde em JSON e encerra. Útil pra endpoints AJAX.
     */
    protected function json(array $dados, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($dados);
        exit;
    }
}