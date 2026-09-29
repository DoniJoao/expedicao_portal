<?php $tituloPagina = 'Início'; ?>

<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h3 class="mb-3">
                    Bem-vindo, <?= htmlspecialchars(Auth::usuario()['nome']) ?> 👋
                </h3>
                <p class="text-muted mb-0">
                    Este é o ponto de partida do portal.
                </p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center p-4">
                <i class="bi bi-cart-plus" style="font-size: 2.5rem; color: #0d9488;"></i>
                <h5 class="mt-3">Pedidos</h5>
                <p class="text-muted small">Criar e gerenciar pedidos</p>
                <span class="badge bg-secondary">Em construção (Fase 8.2)</span>
            </div>
        </div>
    </div>
</div>