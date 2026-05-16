<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

$email = 'olimpiokaluet@gmail.com';
$user = User::where('email', $email)->first();

if ($user) {
    echo "<h1>User Found</h1>";
    echo "<p>Name: " . $user->name . "</p>";
    echo "<p>Email: " . $user->email . "</p>";
    echo "<p>Role: " . $user->role . "</p>";
    echo "<p>Status: " . $user->status . "</p>";
    echo "<p>Is Super Admin: " . ($user->isSuperAdmin() ? 'Yes' : 'No') . "</p>";
} else {
    // List all super admins if this one is not found
    echo "<h1>User Not Found</h1>";
    echo "<p>Listing all Super Admins:</p>";
    $superAdmins = User::where('role', 'super_admin')->get();
    if ($superAdmins->count() > 0) {
        echo "<ul>";
        foreach ($superAdmins as $sa) {
            echo "<li>" . $sa->name . " (" . $sa->email . ") - Status: " . $sa->status . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>No Super Admins found in database.</p>";
    }
}
unlink(__FILE__); // Self-destruct for security
