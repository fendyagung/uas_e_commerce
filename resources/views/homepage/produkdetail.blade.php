@extends('layouts.template')
@section('content')
    <div class="container py-5">
        <div class="row">
            <!-- Kolom Gambar -->
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm border-0" style="border-radius: 20px; overflow: hidden;">
                    @if($itemproduk->foto)
                        <img src="/storage/{{ $itemproduk->foto }}" alt="{{ $itemproduk->nama_produk }}" class="img-fluid"
                            id="mainImage">
                    @else
                        <img src="{{ asset('images/no-image.jpg') }}" alt="{{ $itemproduk->nama_produk }}" class="img-fluid"
                            id="mainImage">
                    @endif
                </div>

                <!-- Thumbnail Images -->
                @if($itemproduk->images->count() > 0)
                    <div class="row mt-3">
                        @foreach($itemproduk->images as $img)
                            <div class="col-3 mb-2">
                                <img src="/storage/{{ $img->foto }}" class="img-thumbnail border-0 shadow-sm thumb-img"
                                    style="cursor: pointer; border-radius: 10px; height: 80px; width: 100%; object-fit: cover;">
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Kolom Info -->
            <div class="col-md-6">
                <div class="pl-md-4">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb bg-transparent p-0 small">
                            <li class="breadcrumb-item"><a href="/" class="text-decoration-none text-muted">Home</a></li>
                            <li class="breadcrumb-item"><a href="/produk" class="text-decoration-none text-muted">Produk</a>
                            </li>
                            <li class="breadcrumb-item active text-primary" aria-current="page">
                                {{ $itemproduk->nama_produk }}
                            </li>
                        </ol>
                    </nav>

                    <h1 class="display-5 font-weight-bold mb-2">{{ $itemproduk->nama_produk }}</h1>
                    <p class="text-muted mb-4">{{ $itemproduk->kategori->nama_kategori ?? 'Tanpa Kategori' }} | Stok: <span
                            class="font-weight-bold text-dark">{{ $itemproduk->qty }} {{ $itemproduk->satuan }}</span></p>

                    <div class="d-flex align-items-center mb-4">
                        <h2 class="text-primary font-weight-bold mb-0">Rp
                            {{ number_format($itemproduk->harga, 0, ',', '.') }}
                        </h2>
                        @if($itemproduk->promo)
                            <span class="badge badge-danger ml-3 py-2 px-3" style="border-radius: 50px;">Potongan Rp
                                {{ number_format($itemproduk->promo->diskon_nominal, 0, ',', '.') }}</span>
                        @endif
                    </div>

                    <div class="mb-5">
                        <h5 class="font-weight-bold mb-3">Deskripsi Produk</h5>
                        <div class="text-muted" style="line-height: 1.8;">
                            {!! nl2br(e($itemproduk->deskripsi_produk)) !!}
                        </div>
                    </div>

                    <div class="card bg-primary text-white border-0 p-4 shadow-sm" style="border-radius: 20px;">
                        <div class="row align-items-center">
                            <div class="col">
                                <h6 class="mb-1 opacity-75">Tanya via WhatsApp?</h6>
                                <h5 class="mb-0 font-weight-bold">Hubungi Admin Kami</h5>
                            </div>
                            <div class="col-auto">
                                <a href="{{ route('cart.add', ['id_produk' => $itemproduk->id]) }}"
                                    class="btn btn-primary btn-lg font-weight-bold" style="border-radius: 12px;">
                                    <i class="fas fa-shopping-cart mr-2"></i> Tambah ke Keranjang
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .thumb-img:hover {
            transform: translateY(-3px);
            transition: all 0.3s ease;
        }

        .breadcrumb-item+.breadcrumb-item::before {
            content: "/";
        }
    </style>

    <script>
        $(document).ready(function () {
            $('.thumb-img').click(function () {
                var newSrc = $(this).attr('src');
                $('#mainImage').attr('src', newSrc);
            });
        });
    </script>
@endsection