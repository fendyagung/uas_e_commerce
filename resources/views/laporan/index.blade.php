@extends('layouts.dashboard')
@section('content')
    <div class="container-fluid">
        <div class="row d-print-none">
            <div class="col">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Filter Laporan Penjualan</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ URL::to('admin/laporan') }}" method="get">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="start_date">Dari Tanggal</label>
                                        <input type="date" name="start_date" id="start_date" class="form-control"
                                            value="{{ $start_date }}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="end_date">Sampai Tanggal</label>
                                        <input type="date" name="end_date" id="end_date" class="form-control"
                                            value="{{ $end_date }}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>&nbsp;</label><br>
                                        <button type="submit" class="btn btn-primary">Filter</button>
                                        <a href="{{ URL::to('admin/laporan') }}" class="btn btn-warning">Reset</a>
                                        <button type="button" class="btn btn-success" onclick="window.print()">Cetak
                                            Laporan</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header d-print-none">
                        <h3 class="card-title">Hasil Laporan</h3>
                    </div>
                    <div class="card-body">
                        <!-- Ringkasan Laporan -->
                        <div class="alert alert-info">
                            <div class="row">
                                <div class="col-md-6">
                                    <h4>Total Transaksi: {{ $total_transaksi }}</h4>
                                </div>
                                <div class="col-md-6 text-right">
                                    <h4>Total Pemasukan: Rp {{ number_format($total_penjualan, 0, ',', '.') }}</h4>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Invoice</th>
                                        <th>Tanggal</th>
                                        <th>Subtotal</th>
                                        <th>Diskon</th>
                                        <th>Ongkir</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($itemtransaksi as $key => $transaksi)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $transaksi->invoice }}</td>
                                            <td>{{ $transaksi->created_at->format('d-m-Y H:i') }}</td>
                                            <td class="text-right">Rp {{ number_format($transaksi->subtotal, 0, ',', '.') }}
                                            </td>
                                            <td class="text-right">Rp {{ number_format($transaksi->diskon, 0, ',', '.') }}</td>
                                            <td class="text-right">Rp {{ number_format($transaksi->ongkir, 0, ',', '.') }}</td>
                                            <td class="text-right">Rp {{ number_format($transaksi->total, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="font-weight-bold">
                                        <td colspan="6" class="text-right">TOTAL PENDAPATAN</td>
                                        <td class="text-right">Rp {{ number_format($total_penjualan, 0, ',', '.') }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        @media print {

            .d-print-none,
            .main-header,
            .main-sidebar,
            .card-header {
                display: none !important;
            }

            .content-wrapper,
            .main-footer {
                margin-left: 0 !important;
            }

            .card {
                box-shadow: none !important;
                border: none !important;
            }
        }
    </style>
@endsection