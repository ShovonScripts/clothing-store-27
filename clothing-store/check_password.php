<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$u = \App\Models\User::where('email', 'jishovon.job@gmail.com')->first();
echo 'Password: ' . $u->password . PHP_EOL;
echo 'Verify: ' . (password_verify('12345678', $u->password) ? 'OK' : 'FAIL') . PHP_EOL;