<?php
/**
 * Script para corrigir as rotas do CashBox
 * Execute: php fix-routes.php
 */

$routesFile = __DIR__ . '/routes/web.php';
$content = file_get_contents($routesFile);

// Procurar o bloco de rotas do cash box
$oldBlock = <<<'EOT'
    // ── CashBox (Caixa Informal) ──────────────────────────────────────
    Route::prefix('cash-boxes')->name('cash-boxes.')->group(function () {
        Route::get('/',                                    [CashBoxController::class, 'index'])->name('index');
        Route::post('/',                                   [CashBoxController::class, 'store'])->name('store');
        Route::post('/{cashBox}/add-funds',                [CashBoxController::class, 'addFunds'])->name('add-funds');
        Route::post('/{cashBox}/purchase-product',         [CashBoxController::class, 'purchaseProduct'])->name('purchase-product');
        Route::delete('/{cashBox}',                        [CashBoxController::class, 'destroy'])->name('destroy');
        Route::get('/api/balance',                         [CashBoxController::class, 'getBalance'])->name('balance');
    });
EOT;

$newBlock = <<<'EOT'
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
EOT;

if (strpos($content, $oldBlock) !== false) {
    $newContent = str_replace($oldBlock, $newBlock, $content);
    file_put_contents($routesFile, $newContent);
    echo "✅ Rotas corrigidas com sucesso!\n";
    echo "A rota 'cash-boxes.create' foi adicionada.\n";
} else {
    echo "❌ Bloco de rotas não encontrado.\n";
    echo "Verifique se o arquivo routes/web.php está correto.\n";
}
?>
