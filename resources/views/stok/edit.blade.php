@extends('layouts.app')

@section('content')
    <div class="grid">
        <section class="col-12 card">
            <div class="card-head">
                <div class="card-title-wrap">
                    <h2 class="card-title">Penyesuaian Stok Manual (Opname)</h2>
                </div>
                <span class="badge solid warning">EDIT MODE</span>
            </div>

            <form action="{{ route('stok.update', $stok->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label">Nama Barang / Material</label>
                    <input name="nama_barang" class="input" type="text" value="{{ old('nama_barang', $stok->nama_barang) }}" required/>
                </div>

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label">Satuan</label>
                    <input name="satuan" class="input" type="text" value="{{ old('satuan', $stok->satuan) }}" required/>
                </div>

                <div style="display: flex; gap: 15px; margin-bottom: 20px;">
                    <div class="field" style="flex: 1; margin-bottom: 0;">
                        <label class="field-label">Total Stok Masuk (Akumulasi)</label>
                        <input name="stok_masuk" class="input" type="number" step="any" min="0" value="{{ old('stok_masuk', rtrim(rtrim($stok->stok_masuk, '0'), '.')) }}" required/>
                    </div>

                    <div class="field" style="flex: 1; margin-bottom: 0;">
                        <label class="field-label">Total Terpakai Produksi</label>
                        <input name="stok_terpakai" class="input" type="number" step="any" min="0" value="{{ old('stok_terpakai', rtrim(rtrim($stok->stok_terpakai, '0'), '.')) }}" required/>
                    </div>
                </div>

                <div class="form-actions" style="margin-top: 30px;">
                    <a href="{{ route('stok.index') }}" class="btn btn--ghost">Batal</a>
                    <button type="submit" class="btn btn--primary">Simpan Penyesuaian</button>
                </div>
            </form>
        </section>
    </div>
@endsection
