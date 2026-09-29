<?php $usuarioLogado = $usuarioLogado ?? Auth::usuario(); ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="/expedicao_portal/index.php?pagina=dashboard">
            <i class="bi bi-box-seam"></i> Portal Expedição
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/expedicao_portal/index.php?pagina=dashboard">
                        <i class="bi bi-house"></i> Início
                    </a>
                </li>
                <!-- Próximos links entram aqui nas Fases 8.2+ -->
            </ul>

            <?php if ($usuarioLogado): ?>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i>
                            <?= htmlspecialchars($usuarioLogado['nome']) ?>
                            <span class="badge bg-secondary ms-1"><?= htmlspecialchars($usuarioLogado['funcao']) ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="/expedicao_portal/index.php?pagina=logout">
                                    <i class="bi bi-box-arrow-right"></i> Sair
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</nav>

<main class="container my-4">