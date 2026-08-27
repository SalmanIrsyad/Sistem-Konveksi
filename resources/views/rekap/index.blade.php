@extends('layouts.app')

@section('content')
<section class="hero" style="margin-top: 5px;">
    <div class="hero-text">
        <span class="eyebrow">Laporan Manajemen</span>
        <h1 class="hero-title">Rekapitulasi Pesanan</h1>
        <p class="hero-sub">Filter dan pantau riwayat pesanan (Pre-Order) berdasarkan bulan tertentu.</p>
    </div>
</section>

<div class="hero-actions" style="display: flex; justify-content: flex-end; width: 100%; margin-bottom: 20px;">
    <a href="{{ route('rekap.export_excel', request()->query()) }}" class="btn btn--success" style="display: inline-flex; align-items: center; gap: 10px; padding: 12px 24px; font-size: 16px; font-weight: 600;">
        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="32" height="32"  viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 15v2a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3v-2m-8 1V4m0 12-4-4m4 4 4-4"/>
        </svg>
        Export
    </a>
</div>

<div class="grid">
    <section class="col-12 card">
        <!-- Form Filter Bulan -->
        <div class="card-head" style="margin-bottom: 20px; border-bottom: 1px solid #f3f4f6; padding-bottom: 15px;">
            <form action="{{ route('rekap.index') }}" method="GET" style="display: flex; align-items: flex-end; gap: 15px;">
                <div class="field" style="margin-bottom: 0;">
                    <label class="field-label" style="font-size: 12px; margin-bottom: 5px;">Pilih Bulan & Tahun</label>
                    <input type="month" name="bulan" class="input" value="{{ $filterBulan ?? \Carbon\Carbon::now()->format('Y-m') }}" required style="width: auto; padding: 8px 12px;">
                </div>
                <button type="submit" class="btn btn--primary" style="display: inline-flex; align-items: center; gap: 6px; padding: 9px 16px;">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
                        <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3" />
                    </svg> Tampilkan Data
                </button>
                <a href="{{ route('rekap.index') }}" class="btn btn--ghost" style="padding: 9px 16px;">Reset</a>
            </form>
        </div>

        <!-- Tabel Hasil Rekap -->
        <div style="overflow-x: auto; margin: 0 -22px">
            <table class="data-table" style="margin: 0 22px; min-width: 900px; width: calc(100% - 44px);">
                <thead>
                    <tr>
                        <th style="width: 50px; text-align: center;">NO</th>
                        <th>Kode Order</th>
                        <th>Konsumen</th>
                        <th>Tgl Terima</th>
                        <th>Jenis Produk</th>
                        <th style="text-align: center;">Jumlah (Pcs)</th>
                        <th>Size</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pesanan as $index => $item)
                        <tr class="data-row">
                            <td style="text-align: center;">{{ $index + 1 }}</td>
                            <td><strong>{{ $item->kode_order }}</strong></td>
                            <td>{{ $item->nama_konsumen }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_terima)->format('d M Y') }}</td>
                            <td>{{ $item->nama_barang }}</td>
                            <td style="text-align: center;">{{ $item->jumlah_barang }}</td>
                            <td>
                                {!! $item?->keterangan_size ? nl2br(e($item?->keterangan_size)) : '-' !!}
                            </td>
                            <td>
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
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 30px; color: #6b7280;">
                                Tidak ada data pesanan pada bulan yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <!-- Footer Tabel untuk Total -->
                @if($pesanan->count() > 0)
                <tfoot>
                    <tr style="background-color: #f9fafb; font-weight: bold;">
                        <td colspan="5" style="text-align: right; padding: 12px;">Total Produk Dipesan:</td>
                        <td style="text-align: center; padding: 12px; color: var(--primary);">{{ $pesanan->sum('jumlah_barang') }} Pcs</td>
                        <td></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </section>
</div>
@endsection
