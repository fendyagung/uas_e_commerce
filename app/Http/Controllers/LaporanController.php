<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $start_date = $request->get('start_date');
        $end_date = $request->get('end_date');

        $itemtransaksi = Transaksi::orderBy('created_at', 'desc');

        if ($start_date && $end_date) {
            $itemtransaksi = $itemtransaksi->whereBetween('created_at', [$start_date, $end_date]);
        }

        $itemtransaksi = $itemtransaksi->get();

        $total_penjualan = $itemtransaksi->sum('total');

        $data = [
            'title' => 'Laporan Penjualan',
            'itemtransaksi' => $itemtransaksi,
            'total_penjualan' => $total_penjualan,
            'total_transaksi' => $itemtransaksi->count(),
            'start_date' => $start_date,
            'end_date' => $end_date
        ];

        return view('laporan.index', $data);
    }
}
