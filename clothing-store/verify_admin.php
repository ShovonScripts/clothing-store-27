<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$u = \App\Models\User::where('email', 'jishovon.job@gmail.com')->first();
if ($u) {
    echo "User found:\n";
    echo "  ID: {$u->id}\n";
    echo "  Name: {$u->name}\n";
    echo "  Email: {$u->email}\n";
    echo "  Active: " . ($u->is_active ? 'yes' : 'no') . "\n";
    echo "  Password hash: " . substr($u->password, 0, 30) . "...\n";
    echo "  Password verify: " . (password_verify('12345678', $u->password) ? 'OK' : 'FAIL') . "\n";
    echo "  Roles: " . $u->getRoleNames()->implode(', ') . "\n";
} else {
    echo "User NOT found in database\n";
}