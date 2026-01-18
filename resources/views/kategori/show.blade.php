@extends('layouts.dashboard')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col col-lg-4 col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Detail Kategori</h3>
                        <div class="card-tools">
                            <a href="{{ route('kategori.index') }}" class="btn btn-sm btn-danger">
                                Tutup
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <tr>
                                    <td>Kode Kategori</td>
                                    <td>
                                        {{ $itemkategori->kode_kategori }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>Nama Kategori</td>
                                    <td>
                                        {{ $itemkategori->nama_kategori }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>Slug</td>
                                    <td>
                                        {{ $itemkategori->slug_kategori }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>Deskripsi</td>
                                    <td>
                                        {{ $itemkategori->deskripsi_kategori }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>Status</td>
                                    <td>
                                        {{ $itemkategori->status }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>Jumlah Produk</td>
                                    <td>
                                        {{ $itemkategori->produks()->count() }} Produk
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
                        <h3 class="card-title">Foto Kategori</h3>
                    </div>
                    <div class="card-body">
                        @if(count($errors) > 0)
                            @foreach($errors->all() as $error)
                                <div class="alert alert-warning">{{ $error }}</div>
                            @endforeach
                        @endif
                        @if ($message = Session::get('error'))
                            <div class="alert alert-warning">
                                <p>{{ $message }}</p>
                            </div>
                        @endif
                        @if ($message = Session::get('success'))
                            <div class="alert alert-success">
                                <p>{{ $message }}</p>
                            </div>
                        @endif

                        @if($itemkategori->foto != null)
                            <img src="{{ \Storage::url($itemkategori->foto) }}" alt="{{ $itemkategori->nama_kategori }}"
                                width='200px' class="img-thumbnail mb-2">
                            <br>
                            <form action="{{ url('/admin/imagekategori/' . $itemkategori->id) }}" method="post"
                                style="display:inline;">
                                @csrf
                                {{ method_field('delete') }}
                                <button type="submit" class="btn btn-sm btn-danger mb-2">
                                    Hapus
                                </button>
                            </form>
                        @else
                            <form action="{{ url('/admin/imagekategori') }}" method="post" enctype="multipart/form-data"
                                class="form-inline">
                                @csrf
                                <div class="form-group">
                                    <input type="file" name="image" id="image">
                                    <input type="hidden" name="kategori_id" value={{ $itemkategori->id }}>
                                </div>
                                <div class="form-group">
                                    <button class="btn btn-primary">Upload</button>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection