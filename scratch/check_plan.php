<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$c = App\Models\Company::where('slug', 'm2j-tecnologias')->first();
if ($c) {
    echo "plan: " . ($c->plan ?? 'NULL') . "\n";
    echo "plan_name: " . ($c->plan_name ?? 'NULL') . "\n";
    echo "plan_item_limit: " . ($c->plan_item_limit ?? 'NULL') . "\n";
    echo "is_active: " . ($c->is_active ? 'true' : 'false') . "\n";
} else {
    echo "Company not found!\n";
}
