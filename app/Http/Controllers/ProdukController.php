<?php

namespace App\Http\Controllers;

use App\Models\produk;
use App\Models\kategori;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = produk::all();

        return view('produk.index', compact('produk'));
    }

    public function create()
    {
        $kategori = kategori::all();

        return view('produk.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $aturan = [
            'nama' => 'required',
            'kategori' => 'required',
            'qty' => 'required|numeric',
            'beli' => 'required|numeric',
            'jual' => 'required|numeric',
        ];

        $pesan = [
            'required' => 'Data ini Wajib Diisi !',
            'numeric' => 'Mohon isi dengan angka'
        ];

        $request->validate($aturan, $pesan);

        produk::create([
            'nama' => $request->nama,
            'id_kategori' => $request->kategori,
            'qty' => $request->qty,
            'harga_beli' => $request->beli,
            'harga_jual' => $request->jual,
        ]);

        return redirect()->route('produk.index');
    }

    public function show($id)
    {
        $produk = produk::findOrFail($id);

        return view('produk.show', compact('produk'));
    }

    public function edit($id)
    {
        $produk = produk::findOrFail($id);

        $kategori = kategori::all();

        return view('produk.edit', compact('produk', 'kategori'));
    }

    public function update(Request $request, $id)
    {
        produk::where('id', $id)
            ->update([
                'nama' => $request->nama,
                'id_kategori' => $request->kategori,
                'qty' => $request->qty,
                'harga_beli' => $request->beli,
                'harga_jual' => $request->jual,
            ]);

        return redirect()->route('produk.index');
    }

    public function destroy($id)
    {
        produk::where('id', $id)->delete();

        return redirect()->route('produk.index');
    }
}
