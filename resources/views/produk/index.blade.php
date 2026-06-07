@extends('layouts.app')

@section('content')

<div class="container">

    <h2>Data Produk</h2>

    <a href="{{ route('produk.create') }}" class="btn btn-primary">
        Tambah Produk
    </a>

    <br><br>

    <table class="table table-bordered text-white">

        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Qty</th>
            <th>Harga Beli</th>
            <th>Harga Jual</th>
            <th>Aksi</th>
        </tr>

        @foreach ($produk as $p)

        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $p->nama }}</td>
            <td>{{ $p->qty }}</td>
            <td>{{ $p->harga_beli }}</td>
            <td>{{ $p->harga_jual }}</td>

            <td>

    <a href="{{ route('produk.show', $p->id) }}"
       class="btn btn-warning btn-sm">
       Detail
    </a>

    <a href="{{ route('produk.edit', $p->id) }}"
       class="btn btn-success btn-sm">
       Edit
    </a>

    <form action="{{ route('produk.destroy', $p->id) }}"
          method="POST"
          style="display:inline;">

        @csrf
        @method('DELETE')

        <button type="submit"
                class="btn btn-danger btn-sm"
                onclick="return confirm('Yakin ingin menghapus data?')">

            Hapus

        </button>

    </form>


</td>

        </tr>

        @endforeach

    </table>

</div>

@endsection