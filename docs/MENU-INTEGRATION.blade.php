<!-- INTEGRAÇÃO DO MENU - PLANEJAMENTO DE COMPRAS -->
<!-- Adicionar ao arquivo: resources/views/layouts/navigation.blade.php -->

<!-- SEÇÃO: COMPRAS E PLANEJAMENTO -->
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapsePurchases" aria-expanded="false">
        <i class="bi bi-cart3"></i>
        <span>Compras</span>
        <i class="bi bi-chevron-down ms-auto"></i>
    </a>
    <ul id="collapsePurchases" class="collapse" data-bs-parent="#sidebarMenu">
        <!-- Pedidos de Compra -->
        <li class="nav-item">
            <a class="nav-link" href="{{ route('purchase-requests.index') }}">
                <i class="bi bi-file-text"></i>
                <span>Pedidos de Compra</span>
                @if(isset($pendingRequestsCount) && $pendingRequestsCount > 0)
                    <span class="badge bg-warning ms-auto">{{ $pendingRequestsCount }}</span>
                @endif
            </a>
        </li>
        
        <!-- Criar Novo Pedido -->
        <li class="nav-item">
            <a class="nav-link" href="{{ route('purchase-requests.create') }}">
                <i class="bi bi-plus-circle"></i>
                <span>Novo Pedido</span>
            </a>
        </li>
        
        <!-- Planos de Compra (apenas Gestor) -->
        @if(auth()->user()->profile->role === 'gestor')
        <li class="nav-item">
            <a class="nav-link" href="{{ route('purchase-plans.dashboard') }}">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard Planos</span>
                @if(isset($validatedRequestsCount) && $validatedRequestsCount > 0)
                    <span class="badge bg-success ms-auto">{{ $validatedRequestsCount }}</span>
                @endif
            </a>
        </li>
        
        <li class="nav-item">
            <a class="nav-link" href="{{ route('purchase-plans.index') }}">
                <i class="bi bi-layers"></i>
                <span>Planos de Compra</span>
            </a>
        </li>
        @endif
    </ul>
</li>

<!-- BADGES NO MENU (Adicionar ao AppServiceProvider ou criar ViewComposer) -->
<?php
// app/Providers/AppServiceProvider.php - Adicionar ao método boot()

use Illuminate\Support\Facades\View;
use App\Models\PurchaseRequest;

View::composer('layouts.navigation', function ($view) {
    if (auth()->check()) {
        $companyId = auth()->user()->company_id;
        $userRole = auth()->user()->profile->role;
        
        // Contador de pedidos pendentes (para Gestor)
        if ($userRole === 'gestor') {
            $pendingRequestsCount = PurchaseRequest::where('company_id', $companyId)
                ->where('status', 'pendente')
                ->count();
                
            $validatedRequestsCount = PurchaseRequest::where('company_id', $companyId)
                ->where('status', 'validado')
                ->count();
                
            $view->with('pendingRequestsCount', $pendingRequestsCount);
            $view->with('validatedRequestsCount', $validatedRequestsCount);
        }
    }
});
?>

<!-- ÍCONES BOOTSTRAP (Verificar se estão incluídos no layout) -->
<!-- Adicionar ao <head> se ainda não estiver presente -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

<!-- ESTILOS CUSTOMIZADOS (Opcional) -->
<style>
/* Adicionar ao arquivo: resources/css/app.css */

/* Submenu de compras */
#collapsePurchases .nav-link {
    padding-left: 2.5rem;
    font-size: 0.9rem;
}

#collapsePurchases .nav-link i {
    font-size: 0.85rem;
    margin-right: 0.5rem;
}

/* Badges no menu */
.nav-link .badge {
    font-size: 0.7rem;
    padding: 0.25rem 0.5rem;
}

/* Highlight do menu ativo */
.nav-link.active {
    background-color: rgba(13, 110, 253, 0.1);
    border-left: 3px solid #0d6efd;
}

/* Ícones do menu */
.nav-link i.bi {
    width: 20px;
    text-align: center;
}
</style>

<!-- EXEMPLO DE ESTRUTURA COMPLETA DO MENU -->
<!-- 
<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">
            
            <!-- Dashboard -->
            <li class="nav-item">
                <a class="nav-link active" href="{{ route('dashboard') }}">
                    <i class="bi bi-house-door"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            
            <!-- Estoque -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseStock">
                    <i class="bi bi-box-seam"></i>
                    <span>Estoque</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="collapseStock" class="collapse">
                    <li><a class="nav-link" href="{{ route('products.index') }}">Produtos</a></li>
                    <li><a class="nav-link" href="{{ route('movements.index') }}">Movimentos</a></li>
                    <li><a class="nav-link" href="{{ route('losses.index') }}">Perdas</a></li>
                </ul>
            </li>
            
            <!-- COMPRAS (NOVO) -->
            [INSERIR CÓDIGO ACIMA AQUI]
            
            <!-- Produção -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseProduction">
                    <i class="bi bi-gear"></i>
                    <span>Produção</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="collapseProduction" class="collapse">
                    <li><a class="nav-link" href="{{ route('boms.index') }}">Fichas Técnicas</a></li>
                    <li><a class="nav-link" href="{{ route('production-audits.index') }}">Auditorias</a></li>
                </ul>
            </li>
            
            <!-- Requisições Internas -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('internal-requests.index') }}">
                    <i class="bi bi-arrow-left-right"></i>
                    <span>Requisições Internas</span>
                </a>
            </li>
            
            <!-- Financeiro -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseFinance">
                    <i class="bi bi-cash-coin"></i>
                    <span>Financeiro</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="collapseFinance" class="collapse">
                    <li><a class="nav-link" href="{{ route('cash-boxes.index') }}">Caixa</a></li>
                    <li><a class="nav-link" href="{{ route('invoices.index') }}">Faturas</a></li>
                </ul>
            </li>
            
            <!-- Configurações (apenas Gestor) -->
            @if(auth()->user()->profile->role === 'gestor')
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseSettings">
                    <i class="bi bi-gear-fill"></i>
                    <span>Configurações</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="collapseSettings" class="collapse">
                    <li><a class="nav-link" href="{{ route('users.index') }}">Usuários</a></li>
                    <li><a class="nav-link" href="{{ route('areas.index') }}">Áreas</a></li>
                    <li><a class="nav-link" href="{{ route('suppliers.index') }}">Fornecedores</a></li>
                </ul>
            </li>
            @endif
            
        </ul>
    </div>
</nav>
-->

<!-- MIDDLEWARE DE PERMISSÕES (Adicionar ao routes/web.php se necessário) -->
<?php
// Exemplo de proteção adicional por permissão

Route::middleware(['auth', 'can:purchase_requests.validate'])->group(function () {
    Route::patch('/purchase-requests/{purchaseRequest}/validate', [PurchaseRequestController::class, 'validate'])
        ->name('purchase-requests.validate');
    Route::patch('/purchase-requests/{purchaseRequest}/reject', [PurchaseRequestController::class, 'reject'])
        ->name('purchase-requests.reject');
});
?>
