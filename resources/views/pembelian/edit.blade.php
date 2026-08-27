@extends('layouts.app')

@section('content')
    <div class="grid">
        <section class="col-12 card">
            <div class="card-head">
                <div class="card-title-wrap">
                    <h2 class="card-title">Update Data Pembelian</h2>
                </div>
                <span class="badge solid warning">EDIT MODE</span>
            </div>

            <form action="{{ route('pembelian.update', $pembelian->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label">Nama Barang / Material<span class="req">*</span></label>
                    <input name="nama_barang" class="input" type="text" value="{{ old('nama_barang', $pembelian->nama_barang) }}" required/>
                </div>

                <div style="display: flex; gap: 15px; margin-bottom: 20px;">
                    <div class="field" style="flex: 1; margin-bottom: 0;">
                        <label class="field-label">Kuantitas (Jumlah)<span class="req">*</span></label>
                        <!-- rtrim digunakan agar angka 2.00 muncul sebagai 2 di form edit -->
                        <input name="jumlah" class="input" type="number" step="any" min="0.1" value="{{ old('jumlah', rtrim(rtrim($pembelian->jumlah, '0'), '.')) }}" required/>
                    </div>

                    <div class="field" style="flex: 1; margin-bottom: 0;">
                        <label class="field-label">Satuan<span class="req">*</span></label>
                        <select name="satuan" class="select" required>
                            <option value="Roll" {{ old('satuan', $pembelian->satuan) == 'Roll' ? 'selected' : '' }}>Roll</option>
                            <option value="Meter" {{ old('satuan', $pembelian->satuan) == 'Meter' ? 'selected' : '' }}>Meter</option>
                            <option value="Kg" {{ old('satuan', $pembelian->satuan) == 'Kg' ? 'selected' : '' }}>Kilogram (Kg)</option>
                            <option value="Pcs" {{ old('satuan', $pembelian->satuan) == 'Pcs' ? 'selected' : '' }}>Pcs (Buah)</option>
                            <option value="Lusin" {{ old('satuan', $pembelian->satuan) == 'Lusin' ? 'selected' : '' }}>Lusin</option>
                            <option value="Pack" {{ old('satuan', $pembelian->satuan) == 'Pack' ? 'selected' : '' }}>Pack</option>
                        </select>
                    </div>
                </div>

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label">Harga Satuan (Rp)<span class="req">*</span></label>
                    <input name="harga" class="input" type="number" min="0" value="{{ old('harga', $pembelian->harga) }}" required/>
                </div>

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label">Subtotal Sebelumnya</label>
                    <input type="text" class="input" value="Rp {{ number_format($pembelian->subtotal, 0, ',', '.') }} (Akan dihitung ulang jika jumlah/harga diubah)" disabled style="background-color: #f3f4f6; cursor: not-allowed; color: #6b7280;" />
                </div>

                <div class="form-actions" style="margin-top: 30px;">
                    <a href="{{ route('pembelian.index') }}" class="btn btn--ghost">Batal</a>
                    <button type="submit" class="btn btn--primary">Update Data Pembelian</button>
                </div>
            </form>
        </section>
    </div>
@endsection
