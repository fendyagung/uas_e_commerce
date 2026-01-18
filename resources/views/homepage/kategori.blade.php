@extends('layouts.template')
@section('content')
  <div class="container">
    <!-- kategori produk -->
    <div class="row mt-4">
      <div class="col col-md-12 col-sm-12 mb-4">
        <h2 class="text-center">Kategori Produk</h2>
      </div>
      <!-- looping kategori -->
      @foreach($itemkategori as $kategori)
        <div class="col-md-4">
          <div class="card mb-4 shadow-sm">
            <a href="{{ URL::to('kategori/' . $kategori->slug_kategori) }}">
              @if($kategori->foto)
                <img src="{{ asset('storage/' . $kategori->foto) }}" alt="{{ $kategori->nama_kategori }}" class="card-img-top">
              @else
                <img src="{{ asset('images/slide1.jpg') }}" alt="{{ $kategori->nama_kategori }}" class="card-img-top">
              @endif
            </a>
            <div class="card-body">
              <a href="{{ URL::to('kategori/' . $kategori->slug_kategori) }}" class="text-decoration-none">
                <p class="card-text">{{ $kategori->nama_kategori }}</p>
              </a>
            </div>
          </div>
        </div>
      @endforeach
      <!-- end looping kategori -->
    </div>
    <!-- end kategori produk -->
  </div>
@endsection