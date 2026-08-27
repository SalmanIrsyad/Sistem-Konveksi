@extends('layouts.app')

@section('content')
    <!-- Kotak Peringatan Error Validasi -->
    @if ($errors->any())
    <div class="alert danger" style="margin-bottom: 24px;">
        <div class="ico">
            <svg viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
        </div>
        <div class="body">
            <div class="title" style="margin-bottom: 8px;">Gagal Menyimpan Data!</div>
            <div style="display: flex; flex-direction: column; gap: 4px;">
                @foreach ($errors->all() as $error)
                    <div style="font-size: 12.5px;">&bull; {{ $error }}</div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <div class="grid">
        <section class="col-12 card">
            <div class="card-head">
                <div class="card-title-wrap">
                    <h2 class="card-title">Jadwalkan Produksi Jahit</h2>
                </div>
            </div>

            <form action="{{ route('jahit.store') }}" method="POST">
                @csrf

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label">Pilih Hasil Cutting (Sumber Kain)<span class="req">*</span></label>
                    <select name="produksi_cutting_id" class="select" required>
                        <option value="" disabled selected>-- Pilih Antrean Cutting yang Tersedia --</option>
                        @forelse($cuttings as $cut)
                            <option value="{{ $cut->id }}" {{ old('produksi_cutting_id') == $cut->id ? 'selected' : '' }}>
                                {{ $cut->preorder->kode_order ?? 'PO Dihapus' }} - {{ $cut->preorder->nama_barang ?? 'Barang' }}
                                (Potongan Selesai: {{ $cut->hasil_pcs ?? $cut->target_pcs }} Pcs)
                            </option>
                        @empty
                            <option value="" disabled>Semua data cutting sudah masuk ke proses jahit / belum ada data.</option>
                        @endforelse
                    </select>
                    <small style="color: #6b7280; font-size: 11px; margin-top: 4px; display: block;">
                        *Hanya menampilkan data cutting yang belum dipindahkan ke tahap jahit.
                    </small>
                </div>

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label">Nama Operator Jahit<span class="req">*</span></label>
                    <input name="nama_operator" class="input" type="text" value="{{ old('nama_operator') }}" placeholder="Masukkan nama penjahit..." required/>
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
                    <textarea name="keterangan" class="input" rows="3" style="resize: vertical; padding: 10px;" placeholder="Catatan tambahan untuk penjahit (opsional)...">{{ old('keterangan') }}</textarea>
                </div>

                <div class="form-actions" style="margin-top: 30px;">
                    <a href="{{ route('jahit.index') }}" class="btn btn--ghost">Batal</a>
                    <button type="submit" class="btn btn--primary">Simpan Jadwal Jahit</button>
                </div>
            </form>
        </section>
    </div>
@endsection
