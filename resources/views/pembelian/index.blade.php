@extends('layouts.app')

@section('content')
<section class="hero" style="margin-top: 5px;">
    <div class="hero-text">
        <span class="eyebrow">Data Keuangan & Stok</span>
        <h1 class="hero-title">Riwayat Pembelian</h1>
        <p class="hero-sub">Catat dan pantau seluruh pembelian bahan baku, alat, atau keperluan produksi lainnya.</p>
    </div>
    <div class="hero-actions">
        <a href="{{ route('pembelian.create') }}" class="btn btn--primary" style="display: inline-flex; align-items: center; gap: 6px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            Catat Pembelian Baru
        </a>
        <a href="{{ route('pembelian.export_semua') }}" class="btn btn--success" style="display: inline-flex; align-items: center; gap: 10px; padding: 10px 20px; font-size: 14px; font-weight: 600;">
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
            <form action="{{ route('pembelian.index') }}" method="GET" class="data-toolbar" style="display: flex; gap: 15px; flex-wrap: wrap;">
                <div class="data-toolbar-left" style="flex: 1; display: flex; gap: 10px;">
                    <!-- Input Search -->
                    <div class="input-icon" style="flex: 1; max-width: 320px">
                        <span class="ico">
                            <svg viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="7" />
                                <path d="m21 21-4.3-4.3" />
                            </svg>
                        </span>
                        <input class="input" type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama barang..." />
                    </div>

                    <button type="submit" class="btn btn--primary" style="padding: 8px 16px;">Cari</button>

                    <!-- Tombol Reset -->
                    @if(request('search'))
                        <a href="{{ route('pembelian.index') }}" class="btn btn--ghost" style="padding: 8px 16px;">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <div style="overflow-x: auto; margin: 0 -22px">
            <table class="data-table" style="margin: 0 22px; min-width: 900px; width: calc(100% - 44px);">
                <thead>
                    <tr>
                        <th style="width: 50px; text-align: center;">NO</th>
                        <th>Tanggal</th>
                        <th>Nama Barang</th>
                        <th style="text-align: center;">Jumlah & Satuan</th>
                        <th style="text-align: right;">Harga Satuan</th>
                        <th style="text-align: right;">Subtotal</th>
                        <th style="text-align: center; width: 90px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pembelians as $index => $item)
                        <tr class="data-row">
                            <td style="text-align: center;">{{ $index + 1 }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}</td>
                            <td><strong>{{ $item->nama_barang }}</strong></td>
                            <td style="text-align: center;">{{ rtrim(rtrim($item->jumlah, '0'), '.') }} {{ $item->satuan }}</td>
                            <td style="text-align: right;">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td style="text-align: right; font-weight: bold; color: var(--success);">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            <td style="text-align: center;">
                                <div class="data-cell-actions" style="justify-content: center;">
                                    <a href="{{ route('pembelian.edit', $item->id) }}" class="btn--icon" aria-label="Edit" style="color: var(--warning)">
                                        <svg viewBox="0 0 24 24" width="16" height="16"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 1 1 3 3L7 19l-4 1 1-4z"/></svg>
                                    </a>
                                    <form action="{{ route('pembelian.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data pembelian ini secara permanen?')">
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
                            <td colspan="7" style="text-align: center; padding: 30px; color: #6b7280;">Belum ada riwayat pembelian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="data-foot">
                <div class="data-foot-info">
                    <span>Menampilkan {{ $pembelians->firstItem() ?? 0 }} - {{ $pembelians->lastItem() ?? 0 }} dari {{ $pembelians->total() }} Riwayat Pembelian</span>
                </div>

                @if ($pembelians->hasPages())
                <div class="pager">
                    <!-- Tombol Previous -->
                    @if ($pembelians->onFirstPage())
                        <button class="pager-btn" disabled="disabled" aria-label="Previous">
                            <svg viewBox="0 0 24 24"><path d="m15 18-6-6 6-6" /></svg>
                        </button>
                    @else
                        <a href="{{ $pembelians->previousPageUrl() }}" class="pager-btn" aria-label="Previous">
                            <svg viewBox="0 0 24 24"><path d="m15 18-6-6 6-6" /></svg>
                        </a>
                    @endif

                    <!-- Nomor Halaman -->
                    @foreach ($pembelians->links()->elements[0] ?? [] as $page => $url)
                        @if ($page == $pembelians->currentPage())
                            <button class="pager-btn is-active">{{ $page }}</button>
                        @else
                            <a href="{{ $url }}" class="pager-btn" style="text-decoration: none; color: inherit;">{{ $page }}</a>
                        @endif
                    @endforeach

                    <!-- Tombol Next -->
                    @if ($pembelians->hasMorePages())
                        <a href="{{ $pembelians->nextPageUrl() }}" class="pager-btn" aria-label="Next">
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
</div>
@endsection
