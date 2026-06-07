@extends('layouts.app')

@section('content')

<div class="container">

    <h2>Edit Produk</h2>

    <form action="{{ route('produk.update', $produk->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Produk</label>

            <input type="text"
                   name="nama"
                   class="form-control text-dark"
                   value="{{ $produk->nama }}">
        </div>

        <br>

        <div class="mb-3">
            <label>Kategori</label>

            <select name="kategori" class="form-control text-dark">

                @foreach ($kategori as $k)

                    <option value="{{ $k->id }}"
                        {{ $produk->id_kategori == $k->id ? 'selected' : '' }}>

                        {{ $k->nama }}

                    </option>

                @endforeach

            </select>
        </div>

        <br>

        <div class="mb-3">
            <label>Qty</label>

            <input type="number"
                   name="qty"
                   class="form-control text-dark"
                   value="{{ $produk->qty }}">
        </div>

        <br>

        <div class="mb-3">
            <label>Harga Beli</label>

            <input type="number"
                   name="beli"
                   class="form-control text-dark"
                   value="{{ $produk->harga_beli }}">
        </div>

        <br>

        <div class="mb-3">
            <label>Harga Jual</label>

            <input type="number"
                   name="jual"
                   class="form-control text-dark"
                   value="{{ $produk->harga_jual }}">
        </div>

        <br>

        <button type="submit" class="btn btn-warning">
            Update
        </button>

    </form>

</div>

@endsection