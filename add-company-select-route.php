<?php
/**
 * Script para adicionar rota GET de seleção de empresa
 */

$routesFile = __DIR__ . '/routes/web.php';
$content = file_get_contents($routesFile);

$oldLine = "        Route::post('/company/select', [CompanySelectionController::class, 'select'])->name('company.select');";
$newLines = "        Route::get('/company/select', [CompanySelectionController::class, 'showForm'])->name('company.select.form');\n        Route::post('/company/select', [CompanySelectionController::class, 'select'])->name('company.select');";

if (strpos($content, $oldLine) !== false) {
    $newContent = str_replace($oldLine, $newLines, $content);
    file_put_contents($routesFile, $newContent);
    echo "✅ Rota GET adicionada com sucesso!\n";
} else {
    echo "❌ Linha não encontrada.\n";
}
?>
