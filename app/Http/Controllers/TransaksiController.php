<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $user = $request->user();
        if ($user->role == 'admin') {
            $itemtransaksi = Transaksi::orderBy('created_at', 'desc');
        } else {
            $itemtransaksi = Transaksi::where('user_id', $user->id)->orderBy('created_at', 'desc');
        }
        $itemtransaksi = $itemtransaksi->paginate(20);
        $data = array(
            'title' => 'Data Transaksi',
            'itemtransaksi' => $itemtransaksi
        );
        return view('transaksi.index', $data)->with('no', ($request->input('page', 1) - 1) * 20);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $itemtransaksi = Transaksi::findOrFail($id);
        $data = array(
            'title' => 'Detail Transaksi',
            'itemtransaksi' => $itemtransaksi
        );
        return view('transaksi.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $itemtransaksi = Transaksi::findOrFail($id);
        $data = array(
            'title' => 'Form Edit Transaksi',
            'itemtransaksi' => $itemtransaksi
        );
        return view('transaksi.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'status_pembayaran' => 'required',
            'status_pengiriman' => 'required',
        ]);
        $itemtransaksi = Transaksi::findOrFail($id);
        $inputan = $request->all();
        $itemtransaksi->update($inputan);
        return redirect()->route('transaksi.index')->with('success', 'Data berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $itemtransaksi = Transaksi::findOrFail($id);
        if ($itemtransaksi->delete()) {
            return back()->with('success', 'Data berhasil dihapus');
        } else {
            return back()->with('error', 'Data gagal dihapus');
        }
    }
}
