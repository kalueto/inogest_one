<?php
// Concurrency test scaffold for Inogest-One
// Usage: php artisan tinker --execute "require 'scripts/run_concurrency_test.php'"
// This script spawns multiple parallel PHP processes to simulate concurrency.

$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\ShiftInventory;
use App\Services\ShiftClosingService;
use Illuminate\Support\Facades\DB;

if (app()->environment('production')) {
    echo "Refusing to run concurrency test in PRODUCTION environment.\n";
    return;
}

$workers = 5; // number of parallel shift close attempts
$pids = [];

for ($i=0;$i<$workers;$i++) {
    $pid = pcntl_fork();
    if ($pid == -1) {
        echo "Could not fork\n";
        break;
    } elseif ($pid) {
        $pids[] = $pid;
    } else {
        // Child process
        try {
            // Create shift and immediately try to close it concurrently
            DB::transaction(function() use (&$i) {
                $shift = ShiftInventory::create([
                    'company_id' => '00000000-0000-0000-0000-000000000000',
                    'user_id' => null,
                    'area_id' => null,
                    'shift_name' => 'Concurrency Test',
                    'shift_date' => now()->toDateString(),
                    'responsible' => 'concurrent-worker',
                    'status' => 'aberto',
                ]);

                $service = app(ShiftClosingService::class);
                $service->closeShift($shift);
                echo "Child {$i}: closed shift {$shift->id}\n";
            });
        } catch (\Exception $e) {
            echo "Child {$i} error: " . $e->getMessage() . "\n";
        }
        exit(0);
    }
}

// Wait for children
foreach ($pids as $pid) {
    pcntl_waitpid($pid, $status);
}

echo "Concurrency test completed. Check storage/logs for details.\n";
