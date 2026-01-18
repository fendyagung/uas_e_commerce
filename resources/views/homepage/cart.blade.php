@extends('layouts.template')

@section('content')
    <div class="container py-4">
        <div class="row">
            <div class="col-12">
                <h2 class="mb-4">Keranjang Belanja</h2>
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                @if(session('cart'))
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th>Qty</th>
                                    <th>Subtotal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach(session('cart') as $id => $details)
                                    <tr>
                                        <td data-th="Product">
                                            <div class="row">
                                                <div class="col-sm-3 hidden-xs">
                                                    <img src="{{ $details['foto'] ? asset('storage/' . $details['foto']) : asset('images/slide1.jpg') }}"
                                                        width="100" class="img-responsive" />
                                                </div>
                                                <div class="col-sm-9">
                                                    <h4 class="nomargin">{{ $details['name'] }}</h4>
                                                </div>
                                            </div>
                                        </td>
                                        <td data-th="Price">Rp {{ number_format($details['price'], 0, ',', '.') }}</td>
                                        <td data-th="Quantity">
                                            <form action="{{ route('cart.update') }}" method="POST">
                                                @csrf
                                                @method('patch')
                                                <input type="hidden" name="id" value="{{ $id }}">
                                                <input type="number" name="qty" value="{{ $details['qty'] }}"
                                                    class="form-control text-center" min="1" onchange="this.form.submit()">
                                            </form>
                                        </td>
                                        <td data-th="Subtotal" class="text-center">Rp
                                            {{ number_format($details['price'] * $details['qty'], 0, ',', '.') }}</td>
                                        <td class="actions" data-th="">
                                            <a href="{{ route('cart.destroy', $id) }}" class="btn btn-danger btn-sm">Hapus</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="5" class="text-right">
                                        <h3><strong>Total Rp {{ number_format($total, 0, ',', '.') }}</strong></h3>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="5" class="text-right">
                                        <a href="{{ url('/') }}" class="btn btn-warning"><i class="fa fa-angle-left"></i> Lanjut
                                            Belanja</a>
                                        <a href="{{ route('checkout') }}" class="btn btn-success">Checkout <i
                                                class="fa fa-angle-right"></i></a>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info">Keranjang belanja kosong</div>
                    <a href="{{ url('/') }}" class="btn btn-primary">Mulai Belanja</a>
                @endif
            </div>
        </div>
    </div>
@endsection