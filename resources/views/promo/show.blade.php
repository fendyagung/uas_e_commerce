@extends('layouts.dashboard')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col col-lg-4 col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Detail Promo</h3>
                        <div class="card-tools">
                            <a href="{{ route('promo.index') }}" class="btn btn-sm btn-danger">
                                Tutup
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <tr>
                                    <td>Produk</td>
                                    <td>
                                        {{ $itempromo->produk->nama_produk }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>Harga Awal</td>
                                    <td>
                                        {{ number_format($itempromo->harga_awal, 2) }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>Diskon</td>
                                    <td>
                                        {{ number_format($itempromo->diskon_nominal, 2) }}
                                        ({{ $itempromo->diskon_persen }}%)
                                    </td>
                                </tr>
                                <tr>
                                    <td>Harga Akhir</td>
                                    <td>
                                        {{ number_format($itempromo->harga_akhir, 2) }}
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col col-lg-8 col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Foto Produk</h3>
                    </div>
                    <div class="card-body">
                        @if($itempromo->produk->foto != null)
                            <img src="{{ \Storage::url($itempromo->produk->foto) }}" alt="{{ $itempromo->produk->nama_produk }}"
                                width='200px' class="img-thumbnail mb-2">
                        @else
                            <p>Tidak ada foto produk</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection