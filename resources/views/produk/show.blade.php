@extends('layouts.app')

@section('content')

<div class="container">

    <h2>Detail Produk</h2>

    <table class="table table-bordered text-white">

        <tr>
            <th>Nama Produk</th>
            <td>{{ $produk->nama }}</td>
        </tr>

        <tr>
            <th>Kategori</th>
            <td>{{ $produk->kategori->nama }}</td>
        </tr>

        <tr>
            <th>Qty</th>
            <td>{{ $produk->qty }}</td>
        </tr>

        <tr>
            <th>Harga Beli</th>
            <td>{{ $produk->harga_beli }}</td>
        </tr>

        <tr>
            <th>Harga Jual</th>
            <td>{{ $produk->harga_jual }}</td>
        </tr>

    </table>

    <a href="{{ route('produk.index') }}"
       class="btn btn-primary">
       Kembali
    </a>

</div>

@endsection