@extends('layouts.template')
@section('content')
    <div class="container">
        <div class="row mt-4">
            <div class="col col-md-12 col-sm-12 mb-4">
                <h2 class="text-center">{{ $title }}</h2>
            </div>
            @foreach($itemproduk as $produk)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm border-0" style="border-radius: 20px; overflow: hidden;">
                        <a href="{{ URL::to('produk/' . $produk->slug_produk) }}">
                            @if($produk->foto)
                                <img src="/storage/{{ $produk->foto }}" alt="{{ $produk->nama_produk }}" class="card-img-top"
                                    style="height: 250px; object-fit: cover;">
                            @else
                                <img src="{{ asset('images/no-image.jpg') }}" alt="{{ $produk->nama_produk }}" class="card-img-top"
                                    style="height: 250px; object-fit: cover;">
                            @endif
                        </a>
                        <div class="card-body d-flex flex-column">
                            <a href="{{ URL::to('produk/' . $produk->slug_produk) }}" class="text-decoration-none text-dark">
                                <h5 class="card-title font-weight-bold mb-1">{{ $produk->nama_produk }}</h5>
                            </a>
                            <p class="text-muted small mb-3">{{ $produk->kategori->nama_kategori ?? 'Tanpa Kategori' }}</p>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="text-primary font-weight-bold mb-0">Rp
                                        {{ number_format($produk->harga, 0, ',', '.') }}
                                    </h5>
                                    <a href="{{ route('cart.add', ['id_produk' => $produk->id]) }}"
                                        class="btn btn-primary btn-sm px-3" style="border-radius: 10px;">Tambah</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="row mt-4">
            <div class="col">
                {{ $itemproduk->links() }}
            </div>
        </div>
    </div>
@endsection