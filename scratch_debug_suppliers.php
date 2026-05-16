<?php

use App\Models\Supplier;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $user = User::where('email', 'olimpiokalueto@gmail.com')->first();
    Auth::login($user);
    
    // Simulating TenantMiddleware
    app()->instance('current_company_id', (string) $user->company_id);

    echo "Fetching suppliers...\n";
    $suppliers = Supplier::query()
        ->orderBy('company_name', 'asc')
        ->paginate(20);
    
    echo "Count: " . $suppliers->count() . "\n";
    foreach ($suppliers as $s) {
        echo "- " . $s->company_name . "\n";
    }
    
    echo "Success!\n";

} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
} catch (\Error $e) {
    echo "Fatal Error: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
