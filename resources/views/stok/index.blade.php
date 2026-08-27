@extends('layouts.app')

@section('content')
    <section class="hero" style="margin-top: 5px;">
        <div class="hero-text">
            <span class="eyebrow">Data Keuangan & Stok</span>
            <h1 class="hero-title">Gudang Penyimpanan</h1>
            <p class="hero-sub">Pantau ketersediaan bahan baku, total barang masuk, dan barang yang sudah terpakai produksi.
            </p>
        </div>
    </section>

    <div class="grid">
        <section class="col-12 card">
            <div class="data-toolbar">
                <form action="{{ route('stok.index') }}" method="GET" class="data-toolbar"
                    style="display: flex; gap: 15px; flex-wrap: wrap;">
                    <div class="data-toolbar-left" style="flex: 1; display: flex; gap: 10px;">
                        <!-- Input Search -->
                        <div class="input-icon" style="flex: 1; max-width: 320px">
                            <span class="ico">
                                <svg viewBox="0 0 24 24">
                                    <circle cx="11" cy="11" r="7" />
                                    <path d="m21 21-4.3-4.3" />
                                </svg>
                            </span>
                            <input class="input" type="search" name="search" value="{{ request('search') }}"
                                placeholder="Cari nama barang..." />
                        </div>

                        <!-- Dropdown Filter Status Stok -->
                        <select name="status" class="select"
                            style="width: 150px; padding: 8px 12px; border-radius: 6px; border: 1px solid var(--border);">
                            <option value="">Semua Status</option>
                            <option value="Aman" {{ request('status') == 'Aman' ? 'selected' : '' }}>Aman (> 5)</option>
                            <option value="Menipis" {{ request('status') == 'Menipis' ? 'selected' : '' }}>Menipis (1 - 5)
                            </option>
                            <option value="Habis" {{ request('status') == 'Habis' ? 'selected' : '' }}>Habis (0)</option>
                        </select>

                        <button type="submit" class="btn btn--primary" style="padding: 8px 16px;">Terapkan</button>

                        <!-- Tombol Reset -->
                        @if (request('search') || request('status'))
                            <a href="{{ route('stok.index') }}" class="btn btn--ghost" style="padding: 8px 16px;">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            <div style="overflow-x: auto; margin: 0 -22px">
                <table class="data-table" style="margin: 0 22px; min-width: 900px; width: calc(100% - 44px);">
                    <thead>
                        <tr>
                            <th style="width: 50px; text-align: center;">NO</th>
                            <th>Nama Barang / Material</th>
                            <th style="text-align: center;">Stok Masuk</th>
                            <th style="text-align: center;">Terpakai Produksi</th>
                            <th style="text-align: center;">Sisa Stok (Akhir)</th>
                            <th style="text-align: center; width: 90px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stoks as $index => $item)
                            <tr class="data-row">
                                <td style="text-align: center;">{{ $index + 1 }}</td>
                                <td><strong>{{ $item->nama_barang }}</strong></td>
                                <td style="text-align: center;">{{ rtrim(rtrim($item->stok_masuk, '0'), '.') }}
                                    {{ $item->satuan }}</td>
                                <td style="text-align: center;">{{ rtrim(rtrim($item->stok_terpakai, '0'), '.') }}
                                    {{ $item->satuan }}</td>
                                <td style="text-align: center;">
                                    @if ($item->stok_akhir <= 0)
                                        <span class="badge danger">Habis</span>
                                    @elseif($item->stok_akhir <= 5)
                                        <span class="badge warning"
                                            style="font-size: 13px;">{{ rtrim(rtrim($item->stok_akhir, '0'), '.') }}
                                            {{ $item->satuan }} (Menipis)</span>
                                    @else
                                        <span class="badge success"
                                            style="font-size: 13px;">{{ rtrim(rtrim($item->stok_akhir, '0'), '.') }}
                                            {{ $item->satuan }}</span>
                                    @endif
                                </td>
                                <td style="text-align: center;">
                                    <div class="data-cell-actions" style="justify-content: center;">
                                        <a href="{{ route('stok.edit', $item->id) }}" class="btn--icon"
                                            aria-label="Edit/Opname" style="color: var(--warning)"
                                            title="Penyesuaian Manual">
                                            <svg viewBox="0 0 24 24" width="16" height="16">
                                                <path d="M12 20h9" />
                                                <path d="M16.5 3.5a2.1 2.1 0 1 1 3 3L7 19l-4 1 1-4z" />
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 30px; color: #6b7280;">Gudang masih
                                    kosong. Tambahkan barang melalui menu Pembelian.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="data-foot">
                <div class="data-foot-info">
                    <span>Menampilkan {{ $stoks->firstItem() ?? 0 }} - {{ $stoks->lastItem() ?? 0 }} dari
                        {{ $stoks->total() }} Item Stok</span>
                </div>

                @if ($stoks->hasPages())
                    <div class="pager">
                        <!-- Tombol Previous -->
                        @if ($stoks->onFirstPage())
                            <button class="pager-btn" disabled="disabled" aria-label="Previous">
                                <svg viewBox="0 0 24 24">
                                    <path d="m15 18-6-6 6-6" />
                                </svg>
                            </button>
                        @else
                            <a href="{{ $stoks->previousPageUrl() }}" class="pager-btn" aria-label="Previous">
                                <svg viewBox="0 0 24 24">
                                    <path d="m15 18-6-6 6-6" />
                                </svg>
                            </a>
                        @endif

                        <!-- Nomor Halaman -->
                        @foreach ($stoks->links()->elements[0] ?? [] as $page => $url)
                            @if ($page == $stoks->currentPage())
                                <button class="pager-btn is-active">{{ $page }}</button>
                            @else
                                <a href="{{ $url }}" class="pager-btn"
                                    style="text-decoration: none; color: inherit;">{{ $page }}</a>
                            @endif
                        @endforeach

                        <!-- Tombol Next -->
                        @if ($stoks->hasMorePages())
                            <a href="{{ $stoks->nextPageUrl() }}" class="pager-btn" aria-label="Next">
                                <svg viewBox="0 0 24 24">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            </a>
                        @else
                            <button class="pager-btn" disabled="disabled" aria-label="Next">
                                <svg viewBox="0 0 24 24">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            </button>
                        @endif
                    </div>
                @endif
            </div>
        </section>
    </div>
@endsection
