@extends('layouts.app')

@section('content')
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
            <div class="title" style="margin-bottom: 8px;">Gagal Memperbarui Data!</div>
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
                    <h2 class="card-title">Update Status Pesanan</h2>
                </div>
                <span class="badge solid warning">EDIT MODE</span>
            </div>

            <form action="{{ route('preorders.update', $preorder->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Field di-disabled agar hanya bisa dibaca (Read-Only) -->
                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label" for="kode_order">Kode Order</label>
                    <input id="kode_order" class="input" type="text" value="{{ $preorder->kode_order }}" disabled/>
                </div>

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label" for="nama_konsumen">Nama Konsumen</label>
                    <input id="nama_konsumen" class="input" type="text" value="{{ $preorder->nama_konsumen }}" disabled/>
                </div>

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label" for="nama_barang">Nama Barang</label>
                    <input id="nama_barang" class="input" type="text" value="{{ $preorder->nama_barang }}" disabled/>
                </div>

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label" for="jumlah_barang">Jumlah Barang</label>
                    <input id="jumlah_barang" class="input" type="number" value="{{ $preorder->jumlah_barang }}" disabled/>
                </div>

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label" for="tanggal_terima">Tanggal Terima</label>
                    <input id="tanggal_terima" class="input" type="date" value="{{ $preorder->tanggal_terima }}" disabled/>
                </div>

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label" for="deadline">Deadline</label>
                    <input id="deadline" class="input" type="date" value="{{ $preorder->deadline }}" disabled/>
                </div>

                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label" for="keterangan_size">
                        Keterangan Size
                    </label>
                    <!-- Variabel diletakkan di antara > dan </textarea> -->
                    <textarea id="keterangan_size" name="keterangan_size" class="input" rows="4" style="resize: vertical; padding: 10px;" disabled>{{ $preorder->keterangan_size }}</textarea>
                </div>

                <!-- Field Status Order tetap bisa diedit -->
                <div class="field" style="margin-bottom: 20px;">
                    <label class="field-label" for="status_order">
                        Status Order<span class="req">*</span>
                    </label>
                    <div class="input-group">
                        <select id="status_order" name="status_order" class="select" required>
                            <option value="" disabled>-- Pilih Status Order --</option>
                            <option value="Pending" {{ old('status_order', $preorder->status_order) == 'Pending' ? 'selected' : '' }}>Pending (Menunggu)</option>
                            <option value="Proses" {{ old('status_order', $preorder->status_order) == 'Proses' ? 'selected' : '' }}>Proses Produksi</option>
                            <option value="Selesai" {{ old('status_order', $preorder->status_order) == 'Selesai' ? 'selected' : '' }}>Selesai (Siap Diambil)</option>
                            <option value="Batal" {{ old('status_order', $preorder->status_order) == 'Batal' ? 'selected' : '' }}>Batal</option>
                        </select>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('preorders.index') }}" class="btn btn--ghost">Cancel</a>
                    <button type="submit" class="btn btn--primary">Update Status</button>
                </div>
            </form>
        </section>
    </div>
@endsection
