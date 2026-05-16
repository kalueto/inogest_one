<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MovementController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\OcrController;
use App\Http\Controllers\BalanceController;
use App\Http\Controllers\Finance\CashBoxController;
use App\Http\Controllers\InternalRequestController;
use App\Http\Controllers\MovementExportController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\Admin\CompanySelectionController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\AdminAuditController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\PurchaseRequestController;
use App\Http\Controllers\PurchasePlanController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::get('/ocr', [OcrController::class, 'index'])->name('ocr.index');
    Route::post('/ocr/process', [OcrController::class, 'process'])->name('ocr.process');
});

/*
|--------------------------------------------------------------------------
| Web Routes - INOGEST-ONE
|--------------------------------------------------------------------------
*/

// 1. ROTA PÚBLICA (Landing Page)
Route::get('/', function () {
    return view('welcome');
});

// 2. GRUPO DE ROTAS PROTEGIDAS
Route::middleware(['auth', 'verified'])->group(function () {

    /**
     * DASHBOARD ESTRATÉGICO
     */
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // --- MÓDULO DE PRODUTOS & INVENTÁRIO ---
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::post('/products/{product}/withdraw', [ProductController::class, 'withdraw'])->name('products.withdraw');
    
    // --- MÓDULO DE STOCK (INVENTÁRIO) ---
    Route::prefix('stock')->name('stock.')->group(function () {
        Route::get('/', [StockController::class, 'index'])->name('index');
        Route::get('/export/pdf', [StockController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/export/excel', [StockController::class, 'exportExcel'])->name('export.excel');
    });

    // --- MÓDULO DE FORNECEDORES ---
    Route::resource('suppliers', SupplierController::class);

    // --- MÓDULO DE FATURAS (ENTRADA DE MERCADORIA) ---
    Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/invoices/create', [InvoiceController::class, 'create'])->name('invoices.create');
    Route::post('/invoices', [InvoiceController::class, 'store'])->name('invoices.store');
    Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');
    Route::post('/invoices/{invoice}/finalize', [InvoiceController::class, 'finalize'])->name('invoices.finalize');
    Route::post('/invoices/{invoice}/cancel', [InvoiceController::class, 'cancel'])->name('invoices.cancel');

    // --- MÓDULO DE MOVIMENTAÇÕES & AUDITORIA ---
    Route::get('/history', [MovementController::class, 'index'])->name('movements.index');
    Route::post('movements/export/pdf', [MovementExportController::class, 'pdf'])->name('movements.export.pdf');
    Route::post('movements/export/excel', [MovementExportController::class, 'excel'])->name('movements.export.excel');

    // --- MÓDULO DE REQUISIÇÕES INTERNAS ---
    Route::resource('internal-requests', InternalRequestController::class)->except(['edit', 'update', 'destroy']);
    Route::post('internal-requests/{internalRequest}/approve', [InternalRequestController::class, 'approve'])->name('internal-requests.approve');
    Route::post('internal-requests/{internalRequest}/reject', [InternalRequestController::class, 'reject'])->name('internal-requests.reject');
    Route::post('internal-requests/{internalRequest}/deliver', [InternalRequestController::class, 'deliver'])->name('internal-requests.deliver');

    // --- MÓDULO FINANCEIRO — BALANCES (Diário de Controlo Financeiro) ---
    Route::prefix('balances')->name('balances.')->group(function () {
        Route::get('/',                    [BalanceController::class, 'index'])->name('index');
        Route::get('/create',              [BalanceController::class, 'create'])->name('create');
        Route::post('/',                   [BalanceController::class, 'store'])->name('store');
        Route::get('/api/purchases-for-date', [BalanceController::class, 'getPurchasesForDate'])->name('purchases-for-date');
        Route::get('/export/pdf',          [BalanceController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/export/excel',        [BalanceController::class, 'exportExcel'])->name('export.excel');
        Route::get('/{balance}/edit',      [BalanceController::class, 'edit'])->name('edit');
        Route::put('/{balance}',           [BalanceController::class, 'update'])->name('update');
        Route::delete('/{balance}',        [BalanceController::class, 'destroy'])->name('destroy');
    });

    // ── CashBox (Caixa Informal) ──────────────────────────────────────
    Route::prefix('cash-boxes')->name('cash-boxes.')->group(function () {
        Route::get('/',                                    [CashBoxController::class, 'index'])->name('index');
        Route::get('/create',                              [CashBoxController::class, 'create'])->name('create');
        Route::post('/',                                   [CashBoxController::class, 'store'])->name('store');
        Route::post('/{cashBox}/add-funds',                [CashBoxController::class, 'addFunds'])->name('add-funds');
        Route::post('/{cashBox}/purchase-product',         [CashBoxController::class, 'purchaseProduct'])->name('purchase-product');
        Route::delete('/{cashBox}',                        [CashBoxController::class, 'destroy'])->name('destroy');
        Route::get('/api/balance',                         [CashBoxController::class, 'getBalance'])->name('balance');
    });

    // --- MÓDULO DE PERFIL ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ── Gestão de Utilizadores ────────────────────────────────────────
    Route::prefix('users')->name('users.')->group(function () {
        // Dashboard com tabs
        Route::get('/', [UserManagementController::class, 'index'])->name('index');

        // Utilizadores
        Route::post('/store', [UserManagementController::class, 'storeUser'])->name('store');
        Route::put('/{user}', [UserManagementController::class, 'updateUser'])->name('update');
        Route::patch('/{user}/toggle', [UserManagementController::class, 'toggleUserStatus'])->name('toggle');
        Route::delete('/{user}', [UserManagementController::class, 'destroyUser'])->name('destroy');

        // Perfis
        Route::post('/profiles', [UserManagementController::class, 'storeProfile'])->name('profiles.store');
        Route::put('/profiles/{profile}', [UserManagementController::class, 'updateProfile'])->name('profiles.update');
        Route::delete('/profiles/{profile}', [UserManagementController::class, 'destroyProfile'])->name('profiles.destroy');

        // Áreas
        Route::post('/areas', [UserManagementController::class, 'storeArea'])->name('areas.store');
        Route::put('/areas/{area}', [UserManagementController::class, 'updateArea'])->name('areas.update');
        Route::delete('/areas/{area}', [UserManagementController::class, 'destroyArea'])->name('areas.destroy');
    });

    // ── MÓDULO DE PLANO DE COMPRAS ────────────────────────────────────
    // Requisições de Compra (Chefe de Área)
    Route::prefix('purchase-requests')->name('purchase-requests.')->group(function () {
        Route::get('/', [PurchaseRequestController::class, 'index'])->name('index');
        Route::get('/create', [PurchaseRequestController::class, 'create'])->name('create');
        Route::post('/', [PurchaseRequestController::class, 'store'])->name('store');
        Route::get('/{purchaseRequest}', [PurchaseRequestController::class, 'show'])->name('show');
        Route::delete('/{purchaseRequest}', [PurchaseRequestController::class, 'destroy'])->name('destroy');
        
        // Ações do Gestor
        Route::patch('/{purchaseRequest}/validate', [PurchaseRequestController::class, 'validateRequest'])->name('validate');
        Route::patch('/{purchaseRequest}/reject', [PurchaseRequestController::class, 'reject'])->name('reject');
        Route::patch('/items/{item}/adjust', [PurchaseRequestController::class, 'adjustItem'])->name('items.adjust');
        
        // API
        Route::get('/api/last-price', [PurchaseRequestController::class, 'getLastPrice'])->name('api.last-price');
    });

    // Configurações da Empresa
    Route::get('/company/settings', [\App\Http\Controllers\CompanySettingsController::class, 'edit'])->name('company.settings');
    Route::put('/company/settings', [\App\Http\Controllers\CompanySettingsController::class, 'update'])->name('company.settings.update');

    // Planos de Compras (Gestor de Estoque)
    Route::prefix('purchase-plans')->name('purchase-plans.')->group(function () {
        Route::get('/', [PurchasePlanController::class, 'index'])->name('index');
        Route::get('/dashboard', [PurchasePlanController::class, 'dashboard'])->name('dashboard');
        Route::post('/consolidate', [PurchasePlanController::class, 'consolidate'])->name('consolidate');
        Route::get('/{purchasePlan}', [PurchasePlanController::class, 'show'])->name('show');
        Route::delete('/{purchasePlan}', [PurchasePlanController::class, 'destroy'])->name('destroy');
        
        // Ações do Plano
        Route::patch('/{purchasePlan}/approve', [PurchasePlanController::class, 'approve'])->name('approve');
        Route::patch('/{purchasePlan}/start-purchasing', [PurchasePlanController::class, 'startPurchasing'])->name('start-purchasing');
        Route::patch('/{purchasePlan}/complete', [PurchasePlanController::class, 'complete'])->name('complete');
        Route::delete('/{purchasePlan}/requests/{purchaseRequest}', [PurchasePlanController::class, 'removeRequest'])->name('remove-request');
        
        // Exportação
        Route::get('/{purchasePlan}/export/pdf', [PurchasePlanController::class, 'exportPdf'])->name('export.pdf');
    });

    // ── MÓDULO DE FICHAS TÉCNICAS (BOM) ───────────────────────────────
    Route::prefix('bom')->name('bom.')->group(function () {
        Route::get('/', [\App\Http\Controllers\BomController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\BomController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\BomController::class, 'store'])->name('store');
        Route::get('/{bom}', [\App\Http\Controllers\BomController::class, 'show'])->name('show');
        Route::get('/{bom}/edit', [\App\Http\Controllers\BomController::class, 'edit'])->name('edit');
        Route::put('/{bom}', [\App\Http\Controllers\BomController::class, 'update'])->name('update');
        Route::delete('/{bom}', [\App\Http\Controllers\BomController::class, 'destroy'])->name('destroy');
        Route::post('/{bom}/duplicate', [\App\Http\Controllers\BomController::class, 'duplicate'])->name('duplicate');
        
        // Importação/Exportação
        Route::get('/import/form', [\App\Http\Controllers\BomController::class, 'importForm'])->name('import.form');
        Route::post('/import', [\App\Http\Controllers\BomController::class, 'import'])->name('import');
        Route::get('/export', [\App\Http\Controllers\BomController::class, 'export'])->name('export');
        Route::get('/template', [\App\Http\Controllers\BomController::class, 'downloadTemplate'])->name('template');
    });

    // ── MÓDULO DE CONTROLE DE PERDAS ──────────────────────────────────
    Route::resource('loss-control', \App\Http\Controllers\LossControlController::class);

    // ── MÓDULO DE ESTOQUE POR ÁREA ────────────────────────────────────
    Route::resource('area-inventory', \App\Http\Controllers\AreaInventoryController::class);

    // ── MÓDULO DE INVENTÁRIO DE TURNO ─────────────────────────────────
    Route::resource('shift-inventory', \App\Http\Controllers\ShiftInventoryController::class);
    Route::post('shift-inventory/{shiftInventory}/close', [\App\Http\Controllers\ShiftInventoryController::class, 'close'])->name('shift-inventory.close');
    Route::post('shift-inventory/{shiftInventory}/validate', [\App\Http\Controllers\ShiftInventoryController::class, 'validateShift'])->name('shift-inventory.validate');

    // ── MÓDULO DE ESPELHAMENTO DE VENDAS ──────────────────────────────
    Route::resource('sales-mirror', \App\Http\Controllers\SalesMirrorController::class);
    Route::get('/sales/import', \App\Livewire\Sales\SalesImport::class)->name('sales.import');
    Route::get('/sales/integration', \App\Livewire\Sales\SalesIntegrationStatus::class)->name('sales.integration');
    
    // Inventário de Turno da Vitrine
    Route::get('/sales/display-shift', \App\Livewire\Sales\DisplayShiftInventoryComponent::class)->name('sales.display-shift');

    // ── MÓDULO DE RELATÓRIOS AVANÇADOS ────────────────────────────────
    Route::prefix('advanced-reports')->name('advanced-reports.')->group(function () {
        Route::get('/', [\App\Http\Controllers\AdvancedReportsController::class, 'index'])->name('index');
        Route::get('/formal', [\App\Http\Controllers\AdvancedReportsController::class, 'formalPurchases'])->name('formal');
        Route::get('/formal/pdf', [\App\Http\Controllers\AdvancedReportsController::class, 'formalPurchasesPdf'])->name('formal.pdf');
        Route::get('/informal', [\App\Http\Controllers\AdvancedReportsController::class, 'informalPurchases'])->name('informal');
        Route::get('/informal/pdf', [\App\Http\Controllers\AdvancedReportsController::class, 'informalPurchasesPdf'])->name('informal.pdf');
        Route::get('/price-updates', [\App\Http\Controllers\AdvancedReportsController::class, 'priceUpdates'])->name('price-updates');
        Route::get('/{id}', [\App\Http\Controllers\AdvancedReportsController::class, 'show'])->name('show');
        Route::post('/export', [\App\Http\Controllers\AdvancedReportsController::class, 'export'])->name('export');
    });

    // ── MÓDULO DE EXPORTAÇÃO DE DADOS ─────────────────────────────────
    Route::prefix('data-export')->name('data-export.')->group(function () {
        Route::get('/', [\App\Http\Controllers\DataExportController::class, 'index'])->name('index');
        Route::post('/export', [\App\Http\Controllers\DataExportController::class, 'export'])->name('export');
    });

    // ── MÓDULO DE IMPORTAÇÃO DE DADOS ─────────────────────────────────
    Route::prefix('data-import')->name('data-import.')->group(function () {
        Route::get('/', [\App\Http\Controllers\DataImportController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\DataImportController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\DataImportController::class, 'store'])->name('store');
        Route::get('/template/{type}', [\App\Http\Controllers\DataImportController::class, 'downloadTemplate'])->name('template.download');
    });

    // ── MÓDULO DE AUTOMAÇÃO & WORKFLOWS ──────────────────────────────
    Route::prefix('automation')->name('automation.')->group(function () {
        Route::get('/', [\App\Http\Controllers\AutomationController::class, 'index'])->name('index');
        Route::get('/workflows', [\App\Http\Controllers\AutomationController::class, 'workflows'])->name('workflows');
        Route::get('/workflows/{run}', [\App\Http\Controllers\AutomationController::class, 'showRun'])->name('workflows.show');
        Route::get('/tasks', [\App\Http\Controllers\AutomationController::class, 'tasks'])->name('tasks');
        Route::post('/tasks/{task}/complete', [\App\Http\Controllers\AutomationController::class, 'completeTask'])->name('tasks.complete');
        Route::get('/approvals', [\App\Http\Controllers\AutomationController::class, 'approvals'])->name('approvals');
        Route::post('/approvals/{flow}/approve', [\App\Http\Controllers\AutomationController::class, 'approve'])->name('approvals.approve');
        Route::post('/approvals/{flow}/reject', [\App\Http\Controllers\AutomationController::class, 'reject'])->name('approvals.reject');
        
        // ── AI-Powered Features ──────────────────────────────────────────
        Route::prefix('ai')->name('ai.')->group(function () {
            Route::get('/task/{task}/analyze', [\App\Http\Controllers\AutomationController::class, 'aiAnalyzeTask'])->name('task.analyze');
            Route::get('/approval/{flow}/suggest', [\App\Http\Controllers\AutomationController::class, 'aiSuggestApproval'])->name('approval.suggest');
            Route::get('/workflow/{run}/predict', [\App\Http\Controllers\AutomationController::class, 'aiPredictCompletion'])->name('workflow.predict');
            Route::get('/anomalies', [\App\Http\Controllers\AutomationController::class, 'aiAnomalies'])->name('anomalies');
            Route::post('/chat', [\App\Http\Controllers\AutomationController::class, 'aiChat'])->name('chat');
        });
    });

    // ══════════════════════════════════════════════════════════════════
    // ── MÓDULO DE PRODUÇÃO (Central de Dosagem + Mapa de Produção)  ──
    // ══════════════════════════════════════════════════════════════════
    Route::prefix('production')->name('production.')->group(function () {

        // Central de Dosagem (KG → Doses)
        Route::prefix('dosing')->name('dosing.')->group(function () {
            Route::get('/',          [\App\Http\Controllers\Production\DosingCenterController::class, 'index'])  ->name('index');
            Route::post('/',         [\App\Http\Controllers\Production\DosingCenterController::class, 'store'])  ->name('store');
            Route::get('/{id}',      [\App\Http\Controllers\Production\DosingCenterController::class, 'show'])   ->name('show');
            Route::get('/api/preview',[\App\Http\Controllers\Production\DosingCenterController::class, 'calculatePreview'])->name('api.preview');
        });

        // Mapa de Produção Diário
        Route::prefix('map')->name('map.')->group(function () {
            Route::get('/',              [\App\Http\Controllers\Production\ProductionMapController::class, 'index'])     ->name('index');
            Route::post('/',             [\App\Http\Controllers\Production\ProductionMapController::class, 'store'])     ->name('store');
            Route::post('/{id}/close',   [\App\Http\Controllers\Production\ProductionMapController::class, 'closeShift'])->name('close');
        });

        // Gestão de Rendimentos
        Route::prefix('yields')->name('yields.')->group(function () {
            Route::get('/',         [\App\Http\Controllers\Production\ProductYieldController::class, 'index']) ->name('index');
            Route::get('/create',   [\App\Http\Controllers\Production\ProductYieldController::class, 'create'])->name('create');
            Route::post('/',        [\App\Http\Controllers\Production\ProductYieldController::class, 'store']) ->name('store');
            Route::get('/{id}/edit',[\App\Http\Controllers\Production\ProductYieldController::class, 'edit'])  ->name('edit');
            Route::put('/{id}',     [\App\Http\Controllers\Production\ProductYieldController::class, 'update'])->name('update');
            Route::delete('/{id}',  [\App\Http\Controllers\Production\ProductYieldController::class, 'destroy'])->name('destroy');
        });

        // Inventário de Turno da Cozinha
        Route::get('/kitchen-shift', \App\Livewire\Production\KitchenShiftInventoryComponent::class)->name('kitchen-shift');
        
        // Gestão da Vitrine (Camada 3)
        Route::get('/display-stock', \App\Livewire\Production\DisplayStockManager::class)->name('display-stock');
    });

    // --- SIDEBAR DINÂMICA ---
    Route::prefix('api/sidebar')->name('sidebar.')->group(function () {
        Route::get('/', [\App\Http\Controllers\SidebarController::class, 'index'])->name('index');
        Route::get('/badges', [\App\Http\Controllers\SidebarController::class, 'badges'])->name('badges');
        Route::get('/context', [\App\Http\Controllers\SidebarController::class, 'context'])->name('context');
    });

    // --- ADMIN: SUPER ADMIN ROUTES ---
    Route::prefix('admin')->name('admin.')->middleware('super_admin')->group(function () {
        Route::get('/company/select', [CompanySelectionController::class, 'showForm'])->name('company.select.form');
        Route::post('/company/select', [CompanySelectionController::class, 'select'])->name('company.select');
        Route::post('/company/clear', [CompanySelectionController::class, 'clear'])->name('company.clear');
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Gestão de Empresas
        Route::resource('companies', \App\Http\Controllers\Admin\CompanyController::class);
        Route::post('/companies/{company}/activate', [\App\Http\Controllers\Admin\CompanyController::class, 'activate'])->name('companies.activate');

        // Gestão de Planos e Faturação SaaS
        Route::prefix('plans')->name('plans.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\PlanController::class, 'index'])->name('index');
            Route::get('/{plan}', [\App\Http\Controllers\Admin\PlanController::class, 'show'])->name('show');
            Route::post('/{plan}/force-approve', [\App\Http\Controllers\Admin\PlanController::class, 'forceApprove'])->name('force-approve');
            Route::delete('/{plan}', [\App\Http\Controllers\Admin\PlanController::class, 'destroy'])->name('destroy');
        });

        // Gestão de Perfis Operacionais
        Route::resource('operational-profiles', \App\Http\Controllers\Admin\OperationalProfileController::class)->only(['index', 'update']);
        Route::post('operational-profiles/assign', [\App\Http\Controllers\Admin\OperationalProfileController::class, 'assignUser'])->name('operational-profiles.assign');

        // Módulo de Auditoria
        Route::get('/audit', [AdminAuditController::class, 'index'])->name('audit.index');
        Route::get('/audit/export/pdf', [AdminAuditController::class, 'exportPdf'])->name('audit.export.pdf');
        Route::get('/audit/export/excel', [AdminAuditController::class, 'exportExcel'])->name('audit.export.excel');

        // Módulo de Reset Seguro
        Route::get('/reset', [\App\Http\Controllers\Admin\AdminResetController::class, 'index'])->name('reset.index');
        Route::post('/reset/all', [\App\Http\Controllers\Admin\AdminResetController::class, 'resetAll'])->name('reset.all');
        Route::post('/reset/{module}', [\App\Http\Controllers\Admin\AdminResetController::class, 'resetModule'])->name('reset.module');

        // Módulo de Backup & Recuperação
        Route::prefix('backups')->name('backups.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\BackupController::class, 'index'])->name('index');
            Route::post('/create', [\App\Http\Controllers\Admin\BackupController::class, 'create'])->name('create');
            Route::post('/restore', [\App\Http\Controllers\Admin\BackupController::class, 'restore'])->name('restore');
            Route::post('/download', [\App\Http\Controllers\Admin\BackupController::class, 'download'])->name('download');
            Route::delete('/destroy', [\App\Http\Controllers\Admin\BackupController::class, 'destroy'])->name('destroy');
        });
    });

});

require __DIR__.'/auth.php';

// Onboarding: criar empresa + admin (fluxo público controlado)
Route::middleware('guest')->group(function () {
    Route::get('/onboarding', [CompanyController::class, 'create'])->name('onboarding.create');
    Route::post('/onboarding', [CompanyController::class, 'store'])->name('onboarding.store');
});