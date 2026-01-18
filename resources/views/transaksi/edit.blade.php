@extends('layouts.dashboard')
@section('content')
  <div class="container-fluid">
    <div class="row">
      <div class="col col-lg-8 col-md-8 mb-2">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Item Transaksi: {{ $itemtransaksi->invoice }}</h3>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($itemtransaksi->details as $key => $detail)
                    <tr>
                      <td>{{ $key + 1 }}</td>
                      <td>{{ $detail->produk->nama_produk ?? 'Produk dihapus' }}</td>
                      <td class="text-right">Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                      <td class="text-right">{{ $detail->qty }}</td>
                      <td class="text-right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                  @endforeach
                  <tr>
                    <td colspan="4"><b>Total</b></td>
                    <td class="text-right">
                      <b>Rp {{ number_format($itemtransaksi->subtotal, 0, ',', '.') }}</b>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
          <div class="card-footer">
            <a href="{{ route('transaksi.index') }}" class="btn btn-sm btn-danger">Tutup</a>
          </div>
        </div>
      </div>
      <div class="col col-lg-4 col-md-4">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Ringkasan & Update Status</h3>
          </div>
          <div class="card-body">
            @if(count($errors) > 0)
              @foreach($errors->all() as $error)
                <div class="alert alert-danger">{{ $error }}</div>
              @endforeach
            @endif
            <form action="{{ route('transaksi.update', $itemtransaksi->id) }}" method="post">
              @csrf
              @method('patch')
              <div class="table-responsive">
                <table class="table">
                  <tbody>
                    <tr>
                      <td>Total</td>
                      <td>
                        <input type="text" class="form-control"
                          value="Rp {{ number_format($itemtransaksi->total, 0, ',', '.') }}" readonly>
                      </td>
                    </tr>
                    <tr>
                      <td>Subtotal</td>
                      <td>
                        <input type="text" class="form-control"
                          value="Rp {{ number_format($itemtransaksi->subtotal, 0, ',', '.') }}" readonly>
                      </td>
                    </tr>
                    <tr>
                      <td>Ongkir</td>
                      <td>
                        <input type="text" class="form-control"
                          value="Rp {{ number_format($itemtransaksi->ongkir, 0, ',', '.') }}" readonly>
                      </td>
                    </tr>
                    <tr>
                      <td>Status Pembayaran</td>
                      <td>
                        <select name="status_pembayaran" id="status_pembayaran" class="form-control">
                          <option value="belum" {{ $itemtransaksi->status_pembayaran == 'belum' ? 'selected' : '' }}>Belum
                            Dibayar</option>
                          <option value="sudah" {{ $itemtransaksi->status_pembayaran == 'sudah' ? 'selected' : '' }}>Sudah
                            Dibayar</option>
                        </select>
                      </td>
                    </tr>
                    <tr>
                      <td>Status Pengiriman</td>
                      <td>
                        <select name="status_pengiriman" id="status_pengiriman" class="form-control">
                          <option value="checkout" {{ $itemtransaksi->status_pengiriman == 'checkout' ? 'selected' : '' }}>
                            Checkout</option>
                          <option value="diproses" {{ $itemtransaksi->status_pengiriman == 'diproses' ? 'selected' : '' }}>
                            Diproses</option>
                          <option value="dikirim" {{ $itemtransaksi->status_pengiriman == 'dikirim' ? 'selected' : '' }}>
                            Dikirim</option>
                          <option value="diterima" {{ $itemtransaksi->status_pengiriman == 'diterima' ? 'selected' : '' }}>
                            Diterima</option>
                        </select>
                      </td>
                    </tr>
                    <tr>
                      <td></td>
                      <td>
                        <button type="submit" class="btn btn-primary">Update Status</button>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection