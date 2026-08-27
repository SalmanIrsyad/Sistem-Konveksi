<!-- 1. Memanggil Master Layout (Pastikan nama folder dan file sesuai) -->
@extends('layouts.app')

<!-- 2. Mengisi bagian yang di-yield di master layout -->
@section('content')

    <section class="hero" style="margin-top: 5px;">
        <div class="hero-text">
            <span class="eyebrow">Data Operasional</span>
            <h1 class="hero-title">Manajemen Pesanan</h1>
            <p class="hero-sub">Pantau seluruh pre-order produksi, kelola status, dan tenggat waktu (deadline) di sini.</p>
        </div>
        <div class="hero-actions">
            <!-- Tombol Tambah Data -->
            <a href="{{ route('preorders.create') }}" class="btn btn--primary" style="display: inline-flex; align-items: center; gap: 6px;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                Tambah Pesanan
            </a>

            <a href="{{ route('pesanan.export_semua') }}" class="btn btn--success" style="display: inline-flex; align-items: center; gap: 10px; padding: 10px 20px; font-size: 14px; font-weight: 600;">
                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 15v2a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3v-2m-8 1V4m0 12-4-4m4 4 4-4"/>
                </svg>
                Export Semua Data
            </a>
        </div>
    </section>

    <div class="grid">
        <section class="col-12 card">
            <div class="data-toolbar">
                <form action="{{ route('preorders.index') }}" method="GET" class="data-toolbar" style="display: flex; gap: 15px; flex-wrap: wrap;">
                    <div class="data-toolbar-left" style="flex: 1; display: flex; gap: 10px;">
                        <!-- Input Search -->
                        <div class="input-icon" style="flex: 1; max-width: 320px">
                            <span class="ico">
                                <svg viewBox="0 0 24 24">
                                    <circle cx="11" cy="11" r="7" />
                                    <path d="m21 21-4.3-4.3" />
                                </svg>
                            </span>
                            <input class="input" type="search" name="search" value="{{ request('search') }}" placeholder="Cari kode order atau nama konsumen..." />
                        </div>

                        <!-- Dropdown Filter Status -->
                        <select name="status" class="select" style="width: 150px; padding: 8px 12px; border-radius: 6px; border: 1px solid var(--border);">
                            <option value="">Semua Status</option>
                            <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Proses" {{ request('status') == 'Proses' ? 'selected' : '' }}>Proses</option>
                            <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="Batal" {{ request('status') == 'Batal' ? 'selected' : '' }}>Batal</option>
                        </select>

                        <button type="submit" class="btn btn--primary" style="padding: 8px 16px;">Terapkan</button>

                        <!-- Tombol Reset muncul jika sedang mencari sesuatu -->
                        @if(request('search') || request('status'))
                            <a href="{{ route('preorders.index') }}" class="btn btn--ghost" style="padding: 8px 16px;">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            <div style="overflow-x: auto; margin: 0 -22px">
                <table class="data-table" style="margin: 0 22px; min-width: 950px; width: calc(100% - 44px);">
                    <thead>
                        <tr>
                            <th style="width: 50px; text-align: center;" class="sorted-asc">NO</th>
                            <th>Kode Order</th>
                            <th>Konsumen</th>
                            <th>Jenis Produk</th>
                            <th>Jumlah</th>
                            <th>Tgl Terima</th>
                            <th>Deadline</th>
                            <th>Keterangan Size</th>
                            <th>Status</th>
                            <th style="text-align: center; width: 90px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($preorders as $index => $item)
                            <tr class="data-row">
                                <td style="text-align: center;">{{ $index + 1 }}</td>
                                <td><strong>{{ $item->kode_order }}</strong></td>
                                <td>{{ $item->nama_konsumen }}</td>
                                <td>{{ $item->nama_barang }}</td>
                                <td>{{ $item->jumlah_barang }} Pcs</td>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal_terima)->format('d M Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->deadline)->format('d M Y') }}</td>
                                <td>
                                    {!! $item->keterangan_size ? nl2br(e($item->keterangan_size)) : '-' !!}
                                </td>
                                <td>
                                    <!-- Logika Badge Warna Berdasarkan Status Order -->
                                    @if($item->status_order == 'Pending')
                                        <span class="badge warning">Pending</span>
                                    @elseif($item->status_order == 'Proses')
                                        <span class="badge info">Proses</span>
                                    @elseif($item->status_order == 'Selesai')
                                        <span class="badge success">Selesai</span>
                                    @else
                                        <span class="badge danger">Batal</span>
                                    @endif
                                </td>
                                <td style="text-align: center;">
                                    <div class="data-cell-actions" style="justify-content: center;">
                                        <!-- Tombol Edit -->
                                        <a href="{{ route('preorders.edit', $item->id) }}" class="btn--icon" aria-label="Edit" style="color: var(--warning)">
                                            <svg viewBox="0 0 24 24" width="16" height="16"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 1 1 3 3L7 19l-4 1 1-4z"/></svg>
                                        </a>

                                        <!-- Tombol Hapus -->
                                        <form action="{{ route('preorders.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Data pesanan ini akan dihapus permanen. Lanjutkan?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn--icon" aria-label="Hapus" style="color: var(--danger); background: none; border: none; cursor: pointer;">
                                                <svg viewBox="0 0 24 24" width="16" height="16"><path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <!-- Disesuaikan menjadi colspan 10 agar pas dengan jumlah kolom tabel -->
                                <td colspan="10" style="text-align: center; padding: 30px; color: #6b7280;">Belum ada riwayat pre-order yang masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="data-foot">
                <div class="data-foot-info">
                    <span>Menampilkan {{ $preorders->firstItem() ?? 0 }} - {{ $preorders->lastItem() ?? 0 }} dari {{ $preorders->total() }} Pesanan</span>
                </div>

                @if ($preorders->hasPages())
                <div class="pager">
                    <!-- Tombol Previous -->
                    @if ($preorders->onFirstPage())
                        <button class="pager-btn" disabled="disabled" aria-label="Previous">
                            <svg viewBox="0 0 24 24"><path d="m15 18-6-6 6-6" /></svg>
                        </button>
                    @else
                        <a href="{{ $preorders->previousPageUrl() }}" class="pager-btn" aria-label="Previous">
                            <svg viewBox="0 0 24 24"><path d="m15 18-6-6 6-6" /></svg>
                        </a>
                    @endif

                    <!-- Nomor Halaman -->
                    @foreach ($preorders->links()->elements[0] ?? [] as $page => $url)
                        @if ($page == $preorders->currentPage())
                            <button class="pager-btn is-active">{{ $page }}</button>
                        @else
                            <a href="{{ $url }}" class="pager-btn" style="text-decoration: none; color: inherit;">{{ $page }}</a>
                        @endif
                    @endforeach

                    <!-- Tombol Next -->
                    @if ($preorders->hasMorePages())
                        <a href="{{ $preorders->nextPageUrl() }}" class="pager-btn" aria-label="Next">
                            <svg viewBox="0 0 24 24"><path d="m9 18 6-6-6-6" /></svg>
                        </a>
                    @else
                        <button class="pager-btn" disabled="disabled" aria-label="Next">
                            <svg viewBox="0 0 24 24"><path d="m9 18 6-6-6-6" /></svg>
                        </button>
                    @endif
                </div>
                @endif
            </div>
        </section>

        <div style="display: flex; justify-content: flex-start; margin-top: 20px;">
            <a href="{{ route('cutting.create') }}" class="btn btn--success" style="display: inline-flex; flex-direction: row; align-items: center; gap: 8px; width: fit-content; padding: 10px 24px; white-space: nowrap;">
                <svg width="18" height="18" viewBox="0 0 24 24" style="flex-shrink: 0;">
                    <path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                </svg>
                <span style="font-weight: 500;">Lanjut Proses Cutting</span>
            </a>
        </div>
    </div>

@endsection
