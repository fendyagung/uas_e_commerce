@extends('layouts.dashboard')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col col-lg-6 col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Form Edit Slideshow</h3>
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
                        <form action="{{ route('slideshow.update', $itemslideshow->id) }}" method="post"
                            enctype="multipart/form-data">
                            @csrf
                            @method('patch')
                            <div class="form-group">
                                <label for="foto">Foto</label>
                                <br />
                                @if($itemslideshow->foto != null)
                                    <img src="{{ \Storage::url($itemslideshow->foto) }}"
                                        alt="{{ $itemslideshow->caption_title }}" width='150px' class="img-thumbnail mb-2">
                                @endif
                                <input type="file" name="image" id="image" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="caption_title">Title</label>
                                <input type="text" name="caption_title" class="form-control"
                                    value="{{ $itemslideshow->caption_title }}">
                            </div>
                            <div class="form-group">
                                <label for="caption_content">Content</label>
                                <textarea name="caption_content" id="caption_content" rows="3"
                                    class="form-control">{{ $itemslideshow->caption_content }}</textarea>
                            </div>
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">Update</button>
                                <a href="{{ route('slideshow.index') }}" class="btn btn-danger">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection