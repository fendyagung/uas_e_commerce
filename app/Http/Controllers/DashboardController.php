<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        $itemproduk = Produk::orderBy('created_at', 'desc')->limit(5)->get();
        $produkCount = Produk::count();
        $transaksiCount = Transaksi::count();
        $orderBaruCount = Transaksi::where('status_pembayaran', 'belum')->count(); // Asumsi order baru adalah yang belum dibayar
        $customerCount = \App\Models\User::where('role', 'member')->count();

        $data = array(
            'title' => 'Dashboard',
            'itemproduk' => $itemproduk,
            'produkCount' => $produkCount,
            'transaksiCount' => $transaksiCount,
            'orderBaruCount' => $orderBaruCount,
            'customerCount' => $customerCount,
        );
        return view('dashboard.index', $data);
    }
}