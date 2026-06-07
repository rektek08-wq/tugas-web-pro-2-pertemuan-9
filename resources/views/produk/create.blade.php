@extends('layouts.app')

@section('content')

<div class="container">
    <div class="row">
        <div class="col-md-12">

```
        <div class="panel panel-default">

            <div class="panel-heading">
                <h4>Tambah Data Produk</h4>
            </div>

            <div class="panel-body">

                <form class="form-horizontal"
                      action="{{ route('produk.store') }}"
                      method="POST">

                    @csrf

                    <div class="form-group">
                        <label class="control-label col-sm-2">
                            Nama Produk
                        </label>

                        <div class="col-sm-10">
                            <input type="text"
                                   class="form-control"
                                   name="nama"
                                   value="{{ old('nama') }}">

                            @if ($errors->has('nama'))
                                <span class="text-danger">
                                    {{ $errors->first('nama') }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-sm-2">
                            Kategori Produk
                        </label>

                        <div class="col-sm-10">

                            <select class="form-control"
                                    name="kategori">

                                <option value="">
                                    Pilih Kategori
                                </option>

                                @foreach ($kategori as $k)
                                    <option value="{{ $k->id }}"
                                        {{ old('kategori') == $k->id ? 'selected' : '' }}>
                                        {{ $k->nama }}
                                    </option>
                                @endforeach

                            </select>

                            @if ($errors->has('kategori'))
                                <span class="text-danger">
                                    {{ $errors->first('kategori') }}
                                </span>
                            @endif

                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-sm-2">
                            Qty Awal
                        </label>

                        <div class="col-sm-10">
                            <input type="text"
                                   class="form-control"
                                   name="qty"
                                   value="{{ old('qty') }}">

                            @if ($errors->has('qty'))
                                <span class="text-danger">
                                    {{ $errors->first('qty') }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-sm-2">
                            Harga Jual
                        </label>

                        <div class="col-sm-10">
                            <input type="text"
                                   class="form-control"
                                   name="jual"
                                   value="{{ old('jual') }}">

                            @if ($errors->has('jual'))
                                <span class="text-danger">
                                    {{ $errors->first('jual') }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-sm-2">
                            Harga Beli
                        </label>

                        <div class="col-sm-10">
                            <input type="text"
                                   class="form-control"
                                   name="beli"
                                   value="{{ old('beli') }}">

                            @if ($errors->has('beli'))
                                <span class="text-danger">
                                    {{ $errors->first('beli') }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="col-sm-offset-2 col-sm-10">

                            <button type="submit"
                                    class="btn btn-primary">
                                Simpan
                            </button>

                        </div>
                    </div>

                </form>

            </div>

        </div>

    </div>
</div>
```

</div>

@endsection
