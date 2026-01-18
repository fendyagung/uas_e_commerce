<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $itemcustomer = User::where('role', 'member')->orderBy('name', 'asc');
        if ($request->has('keyword')) {
            $itemcustomer = $itemcustomer->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->keyword . '%')
                    ->orWhere('email', 'like', '%' . $request->keyword . '%')
                    ->orWhere('phone', 'like', '%' . $request->keyword . '%');
            });
        }
        $itemcustomer = $itemcustomer->paginate(10);
        $data = array(
            'title' => 'Data Customer',
            'itemcustomer' => $itemcustomer
        );
        return view('customer.index', $data)->with('no', ($request->input('page', 1) - 1) * 10);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data = array('title' => 'Form Tambah Customer');
        return view('customer.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'phone' => 'required',
            'alamat' => 'required',
        ]);

        $inputan = $request->all();
        $inputan['role'] = 'member';
        $inputan['password'] = Hash::make('12345678');
        $inputan['status'] = 'aktif';

        User::create($inputan);
        return redirect()->route('customer.index')->with('success', 'Data berhasil disimpan');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $itemcustomer = User::findOrFail($id);
        $data = array(
            'title' => 'Form Edit Customer',
            'itemcustomer' => $itemcustomer
        );
        return view('customer.edit', $data);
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
            'name' => 'required',
            'phone' => 'required',
            'alamat' => 'required',
            'status' => 'required',
        ]);

        $itemcustomer = User::findOrFail($id);

        $dataToUpdate = [
            'name' => $request->name,
            'phone' => $request->phone,
            'alamat' => $request->alamat,
            'status' => $request->status,
        ];

        // Only update email if changed (to avoid uniqueness error)
        if ($request->email != $itemcustomer->email) {
            $this->validate($request, [
                'email' => 'required|email|unique:users,email,' . $id,
            ]);
            $dataToUpdate['email'] = $request->email;
        }

        $itemcustomer->update($dataToUpdate);
        return redirect()->route('customer.index')->with('success', 'Data berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $itemcustomer = User::findOrFail($id);

        try {
            if ($itemcustomer->delete()) {
                return back()->with('success', 'Data berhasil dihapus');
            } else {
                return back()->with('error', 'Data gagal dihapus');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Data tidak bisa dihapus karena memiliki riwayat transaksi');
        }
    }
}
