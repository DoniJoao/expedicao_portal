<?php
// ============================================================
// FRONT CONTROLLER — só despacha. Nenhuma regra de negócio aqui.
// ============================================================
session_start();

require_once __DIR__ . '/app/config/database.php';

// Autoload: encontra a classe sozinho em core/, models/, controllers/
spl_autoload_register(function ($classe) {
    $pastas = [
        __DIR__ . '/app/core/',
        __DIR__ . '/app/models/',
        __DIR__ . '/app/controllers/',
    ];
    foreach ($pastas as $pasta) {
        $arquivo = $pasta . $classe . '.php';
        if (file_exists($arquivo)) {
            require_once $arquivo;
            return;
        }
    }
});

// ============================================================
// TABELA DE ROTAS: pagina => [Controller, metodo]
// ============================================================
$rotas = [
    'login'     => ['AuthController',      'login'],
    'logout'    => ['AuthController',      'logout'],

    'dashboard' => ['DashboardController', 'index'],
];

$pagina = $_GET['pagina'] ?? 'dashboard';

if (!array_key_exists($pagina, $rotas)) {
    http_response_code(404);
    require __DIR__ . '/app/views/partials/header.php';
    require __DIR__ . '/app/views/partials/nav.php';
    echo '<main class="container mt-5">';
    echo '<h2>Erro 404 — Página não encontrada</h2>';
    echo '<p class="text-muted">A rota <code>' . htmlspecialchars($pagina) . '</code> não existe.</p>';
    echo '</main>';
    require __DIR__ . '/app/views/partials/footer.php';
    exit;
}

list($classe, $metodo) = $rotas[$pagina];

$controller = new $classe();
$controller->$metodo();