<?php

use App\Models\Balance;
use App\Models\Company;
use App\Services\BalanceService;
use Illuminate\Support\Facades\DB;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$balanceService = app(BalanceService::class);

$companies = Company::all();

echo "Starting balance recalculation for all companies...\n";

foreach ($companies as $company) {
    echo "Processing Company: {$company->name} ({$company->id})\n";
    
    $balances = Balance::where('company_id', $company->id)
        ->orderBy('date')
        ->get();
        
    echo "Found " . $balances->count() . " balance records.\n";
    
    foreach ($balances as $balance) {
        $oldPurchases = $balance->total_purchases;
        $newPurchases = Balance::calculatePurchasesForDate($company->id, $balance->date->toDateString());
        
        if ($oldPurchases != $newPurchases) {
            echo "  Date: {$balance->date->toDateString()} | Purchases: {$oldPurchases} -> {$newPurchases}\n";
            $balance->total_purchases = $newPurchases;
            $balance->recalculateFinal();
            $balance->save();
        }
    }
}

echo "Recalculation complete!\n";
