@extends('layouts.app')

@section('content')
    <div class="grid">
        <section class="col-12 card">
            <div class="card-head">
                <div class="card-title-wrap">
                    <h2 class="card-title">Jadwalkan Produksi Finishing</h2>
                </div>
            </div>

            <form action="{{ route('finishing.store') }}" method="POST">
                @csrf

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label">Pilih Hasil Jahit (Sumber Barang)<span class="req">*</span></label>
                    <select name="produksi_jahit_id" class="select" required>
                        <option value="" disabled selected>-- Pilih Antrean Jahit yang Tersedia --</option>
                        @forelse($jahits as $jht)
                            <option value="{{ $jht->id }}" {{ old('produksi_jahit_id') == $jht->id ? 'selected' : '' }}>
                                {{ $jht->preorder->kode_order ?? 'PO Dihapus' }} - {{ $jht->preorder->nama_barang ?? 'Barang' }}
                                (Jahitan Selesai: {{ $jht->hasil_pcs }} Pcs)
                            </option>
                        @empty
                            <option value="" disabled>Semua data jahit sudah diproses / belum ada hasil jahit yang disetor.</option>
                        @endforelse
                    </select>
                </div>

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label">Nama Operator Finishing<span class="req">*</span></label>
                    <input name="nama_operator" class="input" type="text" value="{{ old('nama_operator') }}" placeholder="Masukkan nama tim/operator finishing..." required/>
                </div>

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label">Tanggal Produksi<span class="req">*</span></label>
                    <input name="tanggal_produksi" class="input" type="date" value="{{ old('tanggal_produksi') ?? \Carbon\Carbon::now()->format('Y-m-d') }}" required/>
                </div>

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label">Target Produksi (Pcs)</label>
                    <input type="text" class="input" value="Otomatis mengikuti jumlah pesanan (PO) awal" disabled style="background-color: #f3f4f6; cursor: not-allowed; color: #6b7280;" />
                </div>

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label">Keterangan Khusus</label>
                    <textarea name="keterangan" class="input" rows="3" style="resize: vertical; padding: 10px;" placeholder="Catatan untuk QC atau Packing (opsional)...">{{ old('keterangan') }}</textarea>
                </div>

                <div class="form-actions" style="margin-top: 30px;">
                    <a href="{{ route('finishing.index') }}" class="btn btn--ghost">Batal</a>
                    <button type="submit" class="btn btn--primary">Simpan Jadwal Finishing</button>
                </div>
            </form>
        </section>
    </div>
@endsection
