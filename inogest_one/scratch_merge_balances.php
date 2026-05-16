<?php

use App\Models\Balance;
use App\Models\Company;
use Illuminate\Support\Facades\DB;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Merging duplicate balance records...\n";

$duplicates = DB::table('balances')
    ->select('company_id', 'date')
    ->whereNull('deleted_at')
    ->groupBy('company_id', 'date')
    ->havingRaw('count(*) > 1')
    ->get();

foreach ($duplicates as $dup) {
    echo "Found duplicates for Company: {$dup->company_id}, Date: {$dup->date}\n";
    
    $records = Balance::where('company_id', $dup->company_id)
        ->whereDate('date', $dup->date)
        ->orderBy('created_at')
        ->get();
        
    $main = $records->first();
    $toDelete = $records->slice(1);
    
    $totalTransferred = $records->sum('transferred_amount');
    $uniquePurchases = Balance::calculatePurchasesForDate($dup->company_id, $dup->date);
    
    echo "  Merging " . $records->count() . " records into ID: {$main->id}\n";
    echo "  Total Transferred: {$totalTransferred}\n";
    echo "  Total Purchases: {$uniquePurchases}\n";
    
    // O saldo inicial do primeiro registo do dia deve ser o saldo final do dia anterior
    $previousFinal = Balance::where('company_id', $dup->company_id)
        ->whereDate('date', '<', $dup->date)
        ->orderByDesc('date')
        ->orderByDesc('created_at')
        ->value('final_balance') ?? 0;

    $main->update([
        'initial_balance' => $previousFinal,
        'transferred_amount' => $totalTransferred,
        'total_purchases' => $uniquePurchases,
    ]);
    $main->recalculateFinal()->save();
    
    foreach ($toDelete as $record) {
        echo "  Deleting ID: {$record->id}\n";
        $record->delete();
    }
}

echo "Merge complete!\n";
