@extends('layouts.app')

@section('content')
    <div class="grid">
        <section class="col-12 card">
            <div class="card-head">
                <div class="card-title-wrap">
                    <h2 class="card-title">Jadwalkan Produksi Cutting</h2>
                </div>
            </div>
            <form action="{{ route('cutting.store') }}" method="POST">
                @csrf

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label">Pilih Pesanan (PO)<span class="req">*</span></label>
                    <select name="order_id" class="select" required>
                        <option value="" disabled selected>-- Pilih Kode Order --</option>
                        @foreach($preorders as $po)
                            <option value="{{ $po->id }}" {{ old('order_id') == $po->id ? 'selected' : '' }}>
                                {{ $po->kode_order }} - {{ $po->nama_barang }} ({{ $po->jumlah_barang }} Pcs)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label">Nama Operator<span class="req">*</span></label>
                    <input name="nama_operator" class="input" type="text" value="{{ old('nama_operator') }}" required/>
                </div>

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label">Tanggal Produksi<span class="req">*</span></label>
                    <input name="tanggal_produksi" class="input" type="date" value="{{ old('tanggal_produksi') }}" required/>
                </div>

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label">Target Potong (Pcs)</label>
                    <input type="text" class="input" value="Otomatis mengikuti jumlah pesanan (PO) awal" disabled style="background-color: #f3f4f6; cursor: not-allowed; color: #6b7280;" />
                    <small style="color: #6b7280; font-size: 11px; margin-top: 4px; display: block;">
                        *Sistem akan otomatis menyesuaikan target dengan jumlah yang ada pada data Pre-Order.
                    </small>
                </div>

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label">Keterangan Khusus</label>
                    <textarea name="keterangan" class="input" rows="3" style="resize: vertical; padding: 10px;">{{ old('keterangan') }}</textarea>
                </div>

                <div class="form-actions">
                    <a href="{{ route('cutting.index') }}" class="btn btn--ghost">Batal</a>
                    <button type="submit" class="btn btn--primary">Simpan Jadwal</button>
                </div>
            </form>
        </section>
    </div>
@endsection
