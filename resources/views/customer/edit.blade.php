@extends('layouts.dashboard')
@section('content')
  <div class="container-fluid">
    <div class="row">
      <div class="col col-lg-6 col-md-6">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">
              Form Edit Customer
            </h3>
            <div class="card-tools">
              <a href="{{ route('customer.index') }}" class="btn btn-sm btn-danger">
                Tutup
              </a>
            </div>
          </div>
          <div class="card-body">
            @if(count($errors) > 0)
              @foreach($errors->all() as $error)
                <div class="alert alert-danger">{{ $error }}</div>
              @endforeach
            @endif
            <form action="{{ route('customer.update', $itemcustomer->id) }}" method="post">
              @csrf
              @method('patch')
              <div class="form-group">
                <label for="name">Nama</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ $itemcustomer->name }}">
              </div>
              <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ $itemcustomer->email }}">
              </div>
              <div class="form-group">
                <label for="phone">No Tlp</label>
                <input type="text" name="phone" id="phone" class="form-control" value="{{ $itemcustomer->phone }}">
              </div>
              <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea name="alamat" id="alamat" rows="3" class="form-control">{{ $itemcustomer->alamat }}</textarea>
              </div>
              <div class="form-group">
                <label for="status">Status</label>
                <select name="status" id="status" class="form-control">
                  <option value="aktif" {{ $itemcustomer->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                  <option value="nonaktif" {{ $itemcustomer->status == 'nonaktif' ? 'selected' : '' }}>Non Aktif</option>
                </select>
              </div>
              <div class="form-group">
                <button type="submit" class="btn btn-primary">Update</button>
                <button type="reset" class="btn btn-warning">Reset</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection