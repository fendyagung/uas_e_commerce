@extends('layouts.template')
@section('content')
    <div class="container py-5">
        <div class="row">
            <!-- Kolom Item & Alamat -->
            <div class="col-md-8">
                <div class="card shadow-sm mb-4" style="border-radius: 15px;">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 font-weight-bold">Item Check Out</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Produk</th>
                                        <th>Harga</th>
                                        <th>Qty</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $no = 1; @endphp
                                    @foreach($cart as $id => $details)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="{{ $details['foto'] ? asset('storage/' . $details['foto']) : asset('images/no-image.jpg')}}"
                                                        style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;"
                                                        class="mr-2">
                                                    <div>{{ $details['name'] }}</div>
                                                </div>
                                            </td>
                                            <td>Rp {{ number_format($details['price'], 0, ',', '.') }}</td>
                                            <td>{{ $details['qty'] }}</td>
                                            <td>
                                                @php
                                                    $subtotalItem = $details['price'] * $details['qty'];
                                                @endphp
                                                Rp {{ number_format($subtotalItem, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm" style="border-radius: 15px;">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 font-weight-bold">Alamat Pengiriman</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nama Penerima</th>
                                        <th>Alamat</th>
                                        <th>No tlp</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>{{ $user->name ?? 'Tamu' }}</td>
                                        <td>
                                            {{ $user->alamat ?? '-' }}
                                        </td>
                                        <td>{{ $user->phone ?? '-' }}</td>
                                        <td>
                                            <a href="{{ url('admin/setting') }}" class="btn btn-success btn-sm">Ubah
                                                Alamat</a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <a href="{{ url('admin/setting') }}" class="btn btn-primary btn-sm mt-3">Tambah Alamat</a>
                    </div>
                </div>
            </div>

            <!-- Kolom Ringkasan -->
            <div class="col-md-4">
                <div class="card shadow-sm" style="border-radius: 15px;">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 font-weight-bold">Ringkasan</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">No Invoice</span>
                            <span class="font-weight-bold text-primary">INV-{{ date('Ymd') }}-{{ rand(100, 999) }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Diskon</span>
                            <span class="text-danger">- Rp 0</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <h5 class="font-weight-bold">Total</h5>
                            <h5 class="font-weight-bold text-primary">Rp {{ number_format($total, 0, ',', '.') }}</h5>
                        </div>
                        <form action="{{ url('checkout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-block py-3 font-weight-bold"
                                style="border-radius: 12px;">Buat
                                Pesanan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection