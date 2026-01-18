<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$produks = App\Models\Produk::where('nama_produk', 'like', '%Sepatu%')->get(['id', 'nama_produk', 'foto']);
echo json_encode($produks, JSON_PRETTY_PRINT);
