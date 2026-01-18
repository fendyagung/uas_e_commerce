<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Slideshow;
use App\Models\Transaksi;

class HomepageController extends Controller
{
    public function index()
    {
        $itemslideshow = Slideshow::all();
        $itemkategori = Kategori::orderBy('nama_kategori', 'asc')->limit(6)->get();
        $itemproduk = Produk::orderBy('created_at', 'desc')->limit(6)->get();
        $itempromo = Produk::whereHas('promo')->orderBy('created_at', 'desc')->limit(3)->get();

        $data = array(
            'title' => 'Homepage Eccomerce SI',
            'itemslideshow' => $itemslideshow,
            'itemkategori' => $itemkategori,
            'itemproduk' => $itemproduk,
            'itempromo' => $itempromo,
        );
        return view('homepage.index', $data);
    }

    public function about()
    {
        $data = array('title' => 'Tentang Kami');
        return view('homepage.about', $data);
    }

    public function kontak()
    {
        $data = array('title' => 'Kontak Kami');
        return view('homepage.kontak', $data);
    }

    public function kategori()
    {
        $itemkategori = Kategori::orderBy('nama_kategori', 'asc')->get();
        $data = array(
            'title' => 'Kategori Produk',
            'itemkategori' => $itemkategori
        );
        return view('homepage.kategori', $data);
    }

    public function produk()
    {
        $itemproduk = Produk::orderBy('created_at', 'desc')->paginate(12);
        $data = array(
            'title' => 'Semua Produk',
            'itemproduk' => $itemproduk
        );
        return view('homepage.produk', $data);
    }

    public function produkdetail($slug)
    {
        $itemproduk = Produk::where('slug_produk', $slug)->first();
        if ($itemproduk) {
            $data = array(
                'title' => $itemproduk->nama_produk,
                'itemproduk' => $itemproduk
            );
            return view('homepage.produkdetail', $data);
        } else {
            // kalau produk tidak ada
            return abort('404');
        }
    }

    public function produkperkategori($slug)
    {
        $itemkategori = Kategori::where('slug_kategori', $slug)->first();
        if ($itemkategori) {
            $itemproduk = Produk::where('kategori_id', $itemkategori->id)
                ->orderBy('created_at', 'desc')
                ->paginate(12);
            $data = array(
                'title' => $itemkategori->nama_kategori,
                'itemproduk' => $itemproduk,
                'itemkategori' => $itemkategori
            );
            return view('homepage.produk', $data);
        }
    }

    public function checkout()
    {
        if (!\Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk checkout');
        }

        $cart = session()->get('cart', []);
        $user = \Auth::user();

        if (empty($cart)) {
            return redirect('/')->with('error', 'Keranjang belanja kosong');
        }

        $total = 0;
        foreach ($cart as $id => $details) {
            $total += $details['price'] * $details['qty'];
        }

        $data = array(
            'title' => 'Checkout',
            'cart' => $cart,
            'total' => $total,
            'user' => $user
        );
        return view('homepage.checkout', $data);
    }

    public function storeOrder(\Illuminate\Http\Request $request)
    {
        if (!\Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }

        $cart = session()->get('cart', []);
        $user = \Auth::user();
        if (empty($cart)) {
            return redirect('/')->with('error', 'Keranjang kosong!');
        }

        $total = 0;
        foreach ($cart as $id => $details) {
            $total += $details['price'] * $details['qty'];
        }

        // 1. Simpan Transaksi Header
        $inputan = [
            'user_id' => $user->id,
            'invoice' => 'INV-' . date('Ymd') . '-' . rand(100, 999),
            'subtotal' => $total,
            'diskon' => 0, // Implementasi promo nanti jika perlu
            'ongkir' => 0,
            'total' => $total,
            'status_pembayaran' => 'belum',
            'status_pengiriman' => 'belum',
        ];
        $transaksi = Transaksi::create($inputan);

        // 2. Simpan Transaksi Detail
        foreach ($cart as $id => $details) {
            \App\Models\TransaksiDetail::create([
                'transaksi_id' => $transaksi->id,
                'produk_id' => $id,
                'qty' => $details['qty'],
                'harga' => $details['price'],
                'subtotal' => $details['price'] * $details['qty']
            ]);
        }

        // 3. Kosongkan Keranjang
        session()->forget('cart');

        return redirect()->route('transaksi.index')->with('success', 'Order berhasil disimpan');
    }
}
