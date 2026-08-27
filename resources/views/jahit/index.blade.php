@extends('layouts.app')

@section('content')
<section class="hero" style="margin-top: 5px;">
    <div class="hero-text">
        <span class="eyebrow">Data Produksi</span>
        <h1 class="hero-title">Manajemen Jahit</h1>
        <p class="hero-sub">Pantau jadwal jahit pakaian, target, dan hasil jahitan dari operator Anda.</p>
    </div>
    <div class="hero-actions">
        <a href="{{ route('jahit.create') }}" class="btn btn--primary" style="display: inline-flex; align-items: center; gap: 6px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            Tambah Jadwal Jahit
        </a>
    </div>
</section>

<div class="grid">
    <section class="col-12 card">
        <!-- Toolbar Pencarian (Desain Konsisten) -->
        <div class="data-toolbar">
            <form action="{{ route('jahit.index') }}" method="GET" class="data-toolbar" style="display: flex; gap: 15px; flex-wrap: wrap;">
                <div class="data-toolbar-left" style="flex: 1; display: flex; gap: 10px;">
                    <!-- Input Search -->
                    <div class="input-icon" style="flex: 1; max-width: 320px">
                        <span class="ico">
                            <svg viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="7" />
                                <path d="m21 21-4.3-4.3" />
                            </svg>
                        </span>
                        <input class="input" type="search" name="search" value="{{ request('search') }}" placeholder="Cari operator, kode order..." />
                    </div>

                    <!-- Dropdown Filter Status -->
                    <select name="status" class="select" style="width: 150px; padding: 8px 12px; border-radius: 6px; border: 1px solid var(--border);">
                        <option value="">Semua Status</option>
                        <option value="Belum Setor" {{ request('status') == 'Belum Setor' ? 'selected' : '' }}>Belum Setor</option>
                        <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>

                    <button type="submit" class="btn btn--primary" style="padding: 8px 16px;">Terapkan</button>

                    <!-- Tombol Reset -->
                    @if(request('search') || request('status'))
                        <a href="{{ route('jahit.index') }}" class="btn btn--ghost" style="padding: 8px 16px;">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <div style="overflow-x: auto; margin: 0 -22px">
            <table class="data-table" style="margin: 0 22px; min-width: 900px; width: calc(100% - 44px);">
                <thead>
                    <tr>
                        <th style="width: 50px; text-align: center;" class="sorted-asc">NO</th>
                        <th>Kode Order</th>
                        <th>Operator Jahit</th>
                        <th>Tgl Produksi</th>
                        <th style="text-align: center;">Target (Pcs)</th>
                        <th>Size</th>
                        <th>Hasil (Pcs)</th>
                        <th>Keterangan</th>
                        <th style="text-align: center; width: 90px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jahits as $index => $item)
                        <tr class="data-row">
                            <td style="text-align: center;">{{ $index + 1 }}</td>
                            <td><strong>{{ $item->preorder->kode_order ?? 'Pesanan Dihapus' }}</strong></td>
                            <td>{{ $item->nama_operator }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_produksi)->format('d M Y') }}</td>
                            <td style="text-align: center;">{{ $item->target_pcs }}</td>
                            <td>
                                {!! $item->preorder->keterangan_size ? nl2br(e($item->preorder->keterangan_size)) : '<span style="color: #9ca3af;">Tidak ada</span>' !!}
                            </td>
                            <td>
                                @if($item->hasil_pcs === null)
                                    <span class="badge warning">Belum Setor</span>
                                @else
                                    <div style="font-weight: 500;">{{ $item->hasil_pcs }} Pcs</div>
                                    @if($item->hasil_pcs < $item->target_pcs)
                                        <small style="color: var(--danger); font-weight: bold;">(Kurang dari target)</small>
                                    @elseif($item->hasil_pcs > $item->target_pcs)
                                        <small style="color: var(--warning); font-weight: bold;">(Lebih dari target)</small>
                                    @else
                                        <small style="color: var(--success); font-weight: bold;">(Selesai Sesuai)</small>
                                    @endif
                                @endif
                            </td>
                            <td>{!! $item->keterangan ? nl2br(e(\Illuminate\Support\Str::limit($item->keterangan, 30))) : '-' !!}</td>
                            <td style="text-align: center;">
                                <div class="data-cell-actions" style="justify-content: center;">
                                    <!-- Tombol Edit -->
                                    <a href="{{ route('jahit.edit', $item->id) }}" class="btn--icon" aria-label="Edit" style="color: var(--warning)">
                                        <svg viewBox="0 0 24 24" width="16" height="16"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 1 1 3 3L7 19l-4 1 1-4z"/></svg>
                                    </a>
                                    <!-- Tombol Hapus -->
                                    <form action="{{ route('jahit.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data jahit ini? Data ini akan dihapus permanen.')">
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
                            <!-- colspan 8 disesuaikan dengan jumlah total kolom tabel jahit -->
                            <td colspan="8" style="text-align: center; padding: 30px; color: #6b7280;">Belum ada jadwal jahit.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="data-foot" style="margin-top: 15px;">
            <div class="data-foot">
                <div class="data-foot-info">
                    <span>Menampilkan {{ $jahits->firstItem() ?? 0 }} - {{ $jahits->lastItem() ?? 0 }} dari {{ $jahits->total() }} Data Jahit</span>
                </div>

                @if ($jahits->hasPages())
                <div class="pager">
                    <!-- Tombol Previous -->
                    @if ($jahits->onFirstPage())
                        <button class="pager-btn" disabled="disabled" aria-label="Previous">
                            <svg viewBox="0 0 24 24"><path d="m15 18-6-6 6-6" /></svg>
                        </button>
                    @else
                        <a href="{{ $jahits->previousPageUrl() }}" class="pager-btn" aria-label="Previous">
                            <svg viewBox="0 0 24 24"><path d="m15 18-6-6 6-6" /></svg>
                        </a>
                    @endif

                    <!-- Nomor Halaman -->
                    @foreach ($jahits->links()->elements[0] ?? [] as $page => $url)
                        @if ($page == $jahits->currentPage())
                            <button class="pager-btn is-active">{{ $page }}</button>
                        @else
                            <a href="{{ $url }}" class="pager-btn" style="text-decoration: none; color: inherit;">{{ $page }}</a>
                        @endif
                    @endforeach

                    <!-- Tombol Next -->
                    @if ($jahits->hasMorePages())
                        <a href="{{ $jahits->nextPageUrl() }}" class="pager-btn" aria-label="Next">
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
        </div>
    </section>

    <!-- Tombol Lanjut Proses Selanjutnya (Opsional, arahkan ke Finishing jika sudah ada modulnya nanti) -->
    <div style="display: flex; justify-content: flex-start; margin-top: 20px;">
        <a href="{{ route('finishing.create') }}" class="btn btn--success" style="display: inline-flex; flex-direction: row; align-items: center; gap: 8px; width: fit-content; padding: 10px 24px; white-space: nowrap;">
            <svg width="18" height="18" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" fill="none" style="flex-shrink: 0;">
                <polyline points="9 11 12 14 22 4"></polyline>
                <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
            </svg>
            <span style="font-weight: 500;">Lanjut Proses Finishing</span>
        </a>
    </div>
</div>
@endsection
