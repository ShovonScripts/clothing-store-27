<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo 'Products: ' . \App\Models\Product::count() . PHP_EOL;
echo 'Variants: ' . \App\Models\ProductVariant::count() . PHP_EOL;