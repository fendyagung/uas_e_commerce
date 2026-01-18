@extends('layouts.dashboard')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col col-lg-4 col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Detail Slideshow</h3>
                        <div class="card-tools">
                            <a href="{{ route('slideshow.index') }}" class="btn btn-sm btn-danger">
                                Tutup
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <tr>
                                    <td>Title</td>
                                    <td>
                                        {{ $itemslideshow->caption_title }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>Content</td>
                                    <td>
                                        {{ $itemslideshow->caption_content }}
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
                        <h3 class="card-title">Foto Slideshow</h3>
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

                        @if($itemslideshow->foto != null)
                            <img src="{{ \Storage::url($itemslideshow->foto) }}" alt="{{ $itemslideshow->caption_title }}"
                                width='400px' class="img-thumbnail mb-2">
                        @else
                            <p>Tidak ada foto</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection