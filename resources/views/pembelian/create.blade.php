@extends('layouts.app')

@section('content')
    <div class="grid">
        <section class="col-12 card">
            <div class="card-head">
                <div class="card-title-wrap">
                    <h2 class="card-title">Catat Pembelian Baru</h2>
                </div>
            </div>

            <form action="{{ route('pembelian.store') }}" method="POST">
                @csrf

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label">Nama Barang / Material<span class="req">*</span></label>
                    <input name="nama_barang" class="input" type="text" value="{{ old('nama_barang') }}" placeholder="Contoh: Kain Cotton Combed 30s, Benang Jahit, dll..." required/>
                </div>

                <!-- Dibungkus flex agar input jumlah dan satuan bisa bersebelahan -->
                <div style="display: flex; gap: 15px; margin-bottom: 20px;">
                    <div class="field" style="flex: 1; margin-bottom: 0;">
                        <label class="field-label">Kuantitas (Jumlah)<span class="req">*</span></label>
                        <!-- atribut step="any" agar mengizinkan angka desimal -->
                        <input name="jumlah" class="input" type="number" step="any" min="0.1" value="{{ old('jumlah') }}" placeholder="Contoh: 10 atau 2.5" required/>
                    </div>

                    <div class="field" style="flex: 1; margin-bottom: 0;">
                        <label class="field-label">Satuan<span class="req">*</span></label>
                        <select name="satuan" class="select" required>
                            <option value="" disabled selected>-- Pilih Satuan --</option>
                            <option value="Roll" {{ old('satuan') == 'Roll' ? 'selected' : '' }}>Roll</option>
                            <option value="Yard" {{ old('satuan') == 'Yard' ? 'selected' : '' }}>Yard</option>
                            <option value="Meter" {{ old('satuan') == 'Meter' ? 'selected' : '' }}>Meter</option>
                            <option value="Kg" {{ old('satuan') == 'Kg' ? 'selected' : '' }}>Kilogram (Kg)</option>
                            <option value="Pcs" {{ old('satuan') == 'Pcs' ? 'selected' : '' }}>Pcs (Buah)</option>
                            <option value="Lusin" {{ old('satuan') == 'Lusin' ? 'selected' : '' }}>Lusin</option>
                            <option value="Pack" {{ old('satuan') == 'Pack' ? 'selected' : '' }}>Pack</option>
                        </select>
                    </div>
                </div>

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label">Harga Satuan (Rp)<span class="req">*</span></label>
                    <input name="harga" class="input" type="number" min="0" value="{{ old('harga') }}" placeholder="Contoh: 50000 (Tanpa titik/koma)" required/>
                </div>

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label">Subtotal (Total Harga)</label>
                    <input type="text" class="input" value="Sistem akan menghitung otomatis (Jumlah × Harga Satuan)" disabled style="background-color: #f3f4f6; cursor: not-allowed; color: #6b7280;" />
                </div>

                <div class="form-actions" style="margin-top: 30px;">
                    <a href="{{ route('pembelian.index') }}" class="btn btn--ghost">Batal</a>
                    <button type="submit" class="btn btn--primary">Simpan Data Pembelian</button>
                </div>
            </form>
        </section>
    </div>
@endsection
