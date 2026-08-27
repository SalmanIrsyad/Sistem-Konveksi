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
            <div class="title" style="margin-bottom: 8px;">Gagal Mengupdate Data!</div>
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
                    <h2 class="card-title">Update Data Jahit</h2>
                </div>
                <span class="badge solid warning">EDIT MODE</span>
            </div>

            <form action="{{ route('jahit.update', $jahit->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Sumber Kain Dikunci (Readonly) -->
                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label">Sumber Cutting (Kain)<span class="req">*</span></label>
                    <input type="text" class="input" value="{{ $jahit->cutting->preorder->kode_order ?? 'PO Dihapus' }} - {{ $jahit->cutting->preorder->nama_barang ?? 'Barang' }} (Target: {{ $jahit->target_pcs }} Pcs)" disabled style="background-color: #f3f4f6; cursor: not-allowed;" />
                    <small style="color: #6b7280; font-size: 11px; margin-top: 4px; display: block;">
                        *Sumber potongan kain tidak dapat diubah. Jika salah, silakan hapus data ini dan buat jadwal baru.
                    </small>
                </div>

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label">Nama Operator Jahit<span class="req">*</span></label>
                    <input name="nama_operator" class="input" type="text" value="{{ old('nama_operator', $jahit->nama_operator) }}" required/>
                </div>

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label">Tanggal Produksi<span class="req">*</span></label>
                    <input name="tanggal_produksi" class="input" type="date" value="{{ old('tanggal_produksi', $jahit->tanggal_produksi) }}" required/>
                </div>

                <div style="display: flex; gap: 15px; margin-bottom: 20px;">
                    <div class="field" style="flex: 1; margin-bottom: 0;">
                        <label class="field-label">Target Produksi (Pcs) <span style="font-weight: normal; font-size: 11px; color: var(--danger);">(Terkunci sesuai PO)</span></label>
                        <!-- Gunakan disabled agar form tidak mengirimkan data ini, nilainya sekadar untuk dilihat -->
                        <input type="number" class="input" value="{{ $jahit->target_pcs }}" disabled style="background-color: #f3f4f6; cursor: not-allowed; font-weight: bold;" />
                    </div>

                    <!-- KOLOM SETOR HASIL JAHITAN -->
                    <div class="field" style="flex: 1; margin-bottom: 0;">
                        <label class="field-label" style=" font-weight: bold;">
                            Hasil Aktual Jahit (Pcs)
                        </label>
                        <input name="hasil_pcs" class="input" type="number" min="0" value="{{ old('hasil_pcs', $jahit->hasil_pcs) }}" placeholder="Isi setelah operator menyetor hasil jahitan..."/>
                    </div>
                </div>


                <div class="field" style="margin-bottom: 20px; padding: 18px; background-color: #f8fafc; border-radius: 8px; border: 1px solid #e2e8f0;">
                    <h3 style="margin-bottom: 15px; font-size: 14px; font-weight: 600; color: var(--primary);">📦 Laporan Pemakaian Bahan Baku</h3>

                    <div id="material-container">
                        <!-- Jika sebelumnya sudah ada bahan yang diinput, kita tampilkan -->
                        @if($jahit->pemakaianBahans->count() > 0)
                            @foreach($jahit->pemakaianBahans as $pemakaian)
                                <div class="material-row" style="display: flex; gap: 15px; flex-wrap: wrap; margin-bottom: 10px; align-items: flex-end;">
                                    <div style="flex: 2; min-width: 200px;">
                                        <label class="field-label">Pilih Bahan</label>
                                        <!-- Perhatikan tanda kurung siku [] pada name -->
                                        <select name="stok_id[]" class="select">
                                            <option value="">-- Pilih --</option>
                                            @foreach($stoks as $stok)
                                                <option value="{{ $stok->id }}" {{ $pemakaian->stok_id == $stok->id ? 'selected' : '' }}>
                                                    {{ $stok->nama_barang }} (Sisa: {{ rtrim(rtrim($stok->stok_akhir, '0'), '.') }} {{ $stok->satuan }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div style="flex: 1; min-width: 120px;">
                                        <label class="field-label">Jumlah Terpakai</label>
                                        <input name="bahan_terpakai[]" class="input" type="number" step="any" min="0.1" value="{{ rtrim(rtrim($pemakaian->jumlah, '0'), '.') }}"/>
                                    </div>
                                    <div>
                                        <button type="button" class="btn--icon btn-remove-row" style="color: var(--danger); padding: 10px; background: none; border: none; cursor: pointer;">
                                            <svg viewBox="0 0 24 24" width="18" height="18"><path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <!-- Default jika belum ada bahan (Kosong) -->
                            <div class="material-row" style="display: flex; gap: 15px; flex-wrap: wrap; margin-bottom: 10px; align-items: flex-end;">
                                <div style="flex: 2; min-width: 200px;">
                                    <label class="field-label">Pilih Bahan</label>
                                    <select name="stok_id[]" class="select">
                                        <option value="">-- Lewati jika tidak ada --</option>
                                        @foreach($stoks as $stok)
                                            <option value="{{ $stok->id }}">{{ $stok->nama_barang }} (Sisa: {{ rtrim(rtrim($stok->stok_akhir, '0'), '.') }} {{ $stok->satuan }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div style="flex: 1; min-width: 120px;">
                                    <label class="field-label">Jumlah Terpakai</label>
                                    <input name="bahan_terpakai[]" class="input" type="number" step="any" min="0.1" placeholder="Contoh: 1.5"/>
                                </div>
                                <div>
                                    <button type="button" class="btn--icon btn-remove-row" style="color: var(--danger); padding: 10px; background: none; border: none; cursor: pointer;">
                                        <svg viewBox="0 0 24 24" width="18" height="18"><path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                    </button>
                                </div>
                            </div>
                        @endif
                    </div>

                    <button type="button" id="btnAddMaterial" style="background: none; border: 1px dashed var(--primary); color: var(--primary); padding: 8px 15px; border-radius: 6px; cursor: pointer; font-size: 13px; font-weight: 500; margin-top: 5px; width: 100%;">
                        + Tambah Bahan Lainnya
                    </button>
                </div>

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label">Keterangan Khusus</label>
                    <textarea name="keterangan" class="input" rows="3" style="resize: vertical; padding: 10px;">{{ old('keterangan', $jahit->keterangan) }}</textarea>
                </div>

                <div class="form-actions" style="margin-top: 30px;">
                    <a href="{{ route('jahit.index') }}" class="btn btn--ghost">Batal</a>
                    <button type="submit" class="btn btn--primary">Update Data Jahit</button>
                </div>
            </form>
        </section>
    </div>

     <!-- Script JavaScript untuk Clone Form -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const container = document.getElementById('material-container');
            const btnAdd = document.getElementById('btnAddMaterial');

            // Tambah baris baru
            btnAdd.addEventListener('click', function () {
                // Ambil baris pertama sebagai template
                const rowTemplates = container.getElementsByClassName('material-row');
                if (rowTemplates.length > 0) {
                    const newRow = rowTemplates[0].cloneNode(true);

                    // Reset value input dan select di baris baru
                    const select = newRow.querySelector('select');
                    const input = newRow.querySelector('input');
                    if(select) select.value = '';
                    if(input) input.value = '';

                    container.appendChild(newRow);
                }
            });

            // Hapus baris (Event Delegation)
            container.addEventListener('click', function (e) {
                if (e.target.closest('.btn-remove-row')) {
                    const rows = container.getElementsByClassName('material-row');
                    // Cegah hapus jika hanya sisa 1 baris
                    if (rows.length > 1) {
                        e.target.closest('.material-row').remove();
                    } else {
                        // Jika sisa 1, kosongkan saja nilainya
                        const row = rows[0];
                        row.querySelector('select').value = '';
                        row.querySelector('input').value = '';
                        alert('Kosongkan pilihan jika tidak menggunakan bahan baku.');
                    }
                }
            });
        });
    </script>
@endsection
