@extends('layouts.app')


@section('content')
    @if ($errors->any())
    <div class="alert danger" style="margin-bottom: 24px;">
        <!-- Ikon Alert (Tanda Seru) -->
        <div class="ico">
            <svg viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
        </div>

        <!-- Isi Pesan Error -->
        <div class="body">
            <div class="title" style="margin-bottom: 8px;">Gagal Menyimpan Data!</div>
            <!-- Menghapus tag ul/li dan menggantinya dengan div agar tidak bentrok dengan CSS reset template -->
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
                  <h2 class="card-title">Input Data Pesanan Masuk</h2>
                </div>
                <span class="badge solid">DRAFT</span>
              </div>
              <form action="{{ route('preorders.store') }}" method="POST">
                @csrf

                {{-- <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label" for="kode_order">
                        Kode Order<span class="req">*</span></label>
                    <input id="kode_order" name="kode_order" class="input" type="text" value="{{ old('kode_order') }}" required/>
                </div> --}}

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label" for="kode_order">Kode Order (Otomatis)</label>

                    <!--
                    1. value diisi dengan variabel $kode_otomatis dari controller
                    2. Tambahkan atribut 'readonly' agar tidak bisa diketik manual
                    3. (Opsional) Tambahkan style warna abu-abu agar terlihat terkunci
                    -->
                    <input id="kode_order" name="kode_order" class="input" type="text" value="{{ $kode_otomatis }}" readonly style="background-color: #f3f4f6; cursor: not-allowed;"
                    />
                </div>

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label" for="nama_konsumen">
                        Nama Konsumen<span class="req">*</span></label>
                    <input id="nama_konsumen" name="nama_konsumen" class="input" type="text" value="{{ old('nama_konsumen') }}" required/>
                </div>

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label" for="nama_barang">
                        Nama Barang<span class="req">*</span></label>
                    <input id="nama_barang" name="nama_barang" class="input" type="text" value="{{ old('nama_barang') }}" required/>
                </div>

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label" for="jumlah_barang">
                        Jumlah Barang<span class="req">*</span></label>
                    <input id="jumlah_barang" name="jumlah_barang" class="input" type="number" min="1" value="{{ old('jumlah_barang') }}" required/>
                </div>

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label" for="tanggal_terima">
                        Tanggal Terima<span class="req">*</span></label>
                    <input id="tanggal_terima" name="tanggal_terima" class="input" type="date" value="{{ old('tanggal_terima') }}" required/>
                </div>

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label" for="deadline">
                        Deadline<span class="req">*</span></label>
                    <input id="deadline" name="deadline" class="input" type="date" value="{{ old('deadline') }}" required/>
                </div>

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label" for="keterangan_size">
                        Keterangan Size
                        <!-- Hapus <span class="req">*</span> karena kolom ini di-set nullable() -->
                    </label>
                    <!-- Menggunakan tag textarea, bukan input -->
                    <textarea id="keterangan_size" name="keterangan_size" class="input" rows="4" style="resize: vertical; padding: 10px;" placeholder="Contoh: 10 Pcs ukuran L (Lingkar Dada 100cm), 5 Pcs ukuran XL..." >{{ old('keterangan_size') }}</textarea>
                </div>

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label" for="status_order">
                        Status Order<span class="req">*</span>
                    </label>
                    <div class="input-group">
                        <select id="status_order" name="status_order" class="select" required>
                            <option value="" disabled {{ old('status_order') ? '' : 'selected' }}>-- Pilih Status Order --</option>
                            <option value="Pending" {{ old('status_order') == 'Pending' ? 'selected' : '' }}>Pending (Menunggu)</option>
                            <option value="Proses" {{ old('status_order') == 'Proses' ? 'selected' : '' }}>Proses Produksi</option>
                            <option value="Selesai" {{ old('status_order') == 'Selesai' ? 'selected' : '' }}>Selesai (Siap Diambil)</option>
                            <option value="Batal" {{ old('status_order') == 'Batal' ? 'selected' : '' }}>Batal</option>
                        </select>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('preorders.index') }}" class="btn btn--ghost">Cancel</a>
                    <button type="submit" class="btn btn--primary">Save profile</button>
                </div>
            </form>
            </section>

@endsection

