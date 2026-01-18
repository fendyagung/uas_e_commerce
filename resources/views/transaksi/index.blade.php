@extends('layouts.dashboard')
@section('content')
  <div class="container-fluid">
    <div class="row">
      <div class="col">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">
              Data Transaksi
            </h3>
          </div>
          <div class="card-body">
            @if(session('success'))
              <div class="alert alert-success">
                {{ session('success') }}
              </div>
            @endif
            <div class="table-responsive">
              <table class="table">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Customer</th>
                    <th>Invoice</th>
                    <th>Sub Total</th>
                    <th>Diskon</th>
                    <th>Ongkir</th>
                    <th>Total</th>
                    <th>Status Pembayaran</th>
                    <th>Status</th>
                    <th></th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($itemtransaksi as $transaksi)
                    <tr>
                      <td>{{ ++$no }}</td>
                      <td>{{ $transaksi->user->name ?? 'User dihapus' }}</td>
                      <td>{{ $transaksi->invoice }}</td>
                      <td>{{ number_format($transaksi->subtotal, 0, ',', '.') }}</td>
                      <td>{{ number_format($transaksi->diskon, 0, ',', '.') }}</td>
                      <td>{{ number_format($transaksi->ongkir, 0, ',', '.') }}</td>
                      <td>{{ number_format($transaksi->total, 0, ',', '.') }}</td>
                      <td>{{ $transaksi->status_pembayaran }}</td>
                      <td>{{ $transaksi->status_pengiriman }}</td>
                      <td>
                        <a href="{{ route('transaksi.show', $transaksi->id) }}" class="btn btn-sm btn-info mb-2">
                          Detail
                        </a>
                        <a href="{{ route('transaksi.edit', $transaksi->id) }}" class="btn btn-sm btn-primary mb-2">
                          Edit
                        </a>
                        <form action="{{ route('transaksi.destroy', $transaksi->id) }}" method="post"
                          style="display:inline;">
                          @csrf
                          @method('delete')
                          <button type="submit" class="btn btn-sm btn-danger mb-2"
                            onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')">Hapus</button>
                        </form>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
              {{ $itemtransaksi->links() }}
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection