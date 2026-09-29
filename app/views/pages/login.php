<div class="row justify-content-center" style="margin-top: 8vh;">
    <div class="col-md-5 col-lg-4">

        <div class="text-center mb-4">
            <i class="bi bi-box-seam" style="font-size: 3rem; color: #0d9488;"></i>
            <h4 class="mt-2 mb-1">Portal Expedição</h4>
            <p class="text-muted small">Acesso restrito ao faturamento e vendas</p>
        </div>

        <?php if (($erro ?? null) === 'credenciais'): ?>
            <div class="alert alert-danger py-2">
                <i class="bi bi-exclamation-triangle"></i> E-mail ou senha incorretos.
            </div>
        <?php elseif (($erro ?? null) === 'permissao'): ?>
            <div class="alert alert-warning py-2">
                <i class="bi bi-shield-exclamation"></i> Sua função não tem acesso ao portal.
            </div>
        <?php elseif (($erro ?? null) === 'campos'): ?>
            <div class="alert alert-warning py-2">
                <i class="bi bi-info-circle"></i> Preencha e-mail e senha.
            </div>
        <?php elseif (($erro ?? null) === 'login'): ?>
            <div class="alert alert-info py-2">
                <i class="bi bi-lock"></i> Faça login para continuar.
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form method="POST" action="/expedicao_portal/index.php?pagina=login">
                    <div class="mb-3">
                        <label class="form-label">E-mail</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" class="form-control" required autofocus>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Senha</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" name="senha" class="form-control" required>
                        </div>
                    </div>

                    <button type="submit" class="btn w-100" style="background-color: #0d9488; border-color: #0d9488; color: white;">
                        <i class="bi bi-box-arrow-in-right"></i> Entrar
                    </button>
                </form>
            </div>
        </div>

        <p class="text-center text-muted small mt-3 mb-0">
            App de expedição? Use o aplicativo Flutter.
        </p>

    </div>
</div>