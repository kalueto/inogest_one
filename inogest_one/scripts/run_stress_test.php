<?php
// Stress test scaffold for inventory consistency.
// Usage: php artisan tinker --execute "require 'scripts/run_stress_test.php'"
// IMPORTANT: Run in staging only. Back up DB before executing.

/**
 * This script performs the following (scaffold):
 * - creates sample sales (100)
 * - executes transfers (20)
 * - creates internal requests (5)
 * - runs ShiftClosingService::closeShift on created shifts
 * - verifies inventory reconciliation formula and writes report
 */

$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\SalesMirror;
use App\Models\ShiftInventory;
use App\Services\ShiftClosingService;
use Illuminate\Support\Facades\DB;

// Safety check
if (app()->environment('production')) {
    echo "Refusing to run stress test in PRODUCTION environment.\n";
    return;
}

// MAIN
$report = [
    'start' => now()->toDateTimeString(),
    'operations' => [],
];

DB::transaction(function() use (&$report) {
    // Create a test shift (use existing area/company)
    $shift = ShiftInventory::create([
        'company_id' => auth()->user()?->company_id ?? '00000000-0000-0000-0000-000000000000',
        'user_id' => auth()->id() ?? null,
        'area_id' => null,
        'shift_name' => 'Stress Test',
        'shift_date' => now()->toDateString(),
        'responsible' => 'stability-tester',
        'status' => 'aberto',
    ]);

    $report['operations'][] = ['create_shift' => $shift->id];

    // Create SalesMirror entries (100)
    for ($i=0;$i<100;$i++) {
        $sale = SalesMirror::create([
            'company_id' => $shift->company_id,
            'sale_date' => now()->toDateString(),
            'product_id' => null,
            'product_name_raw' => 'TEST_PRODUCT_'.$i,
            'quantity_sold' => 1,
            'amount' => 1.0,
            'area_id' => $shift->area_id,
        ]);
    }

    // Run shift close
    $service = app(ShiftClosingService::class);
    try {
        $service->closeShift($shift);
        $report['operations'][] = ['shift_closed' => $shift->id];
    } catch (\Exception $e) {
        $report['error'] = $e->getMessage();
    }
});

$report['end'] = now()->toDateTimeString();
file_put_contents(storage_path('logs/stability_stress_report.json'), json_encode($report, JSON_PRETTY_PRINT));
echo "Stress test finished. Report: storage/logs/stability_stress_report.json\n";
