@extends('layouts.app')

@section('content')
<section class="hero" style="margin-top: 5px;">
    <div class="hero-text">
        <span class="eyebrow">Laporan Keuangan</span>
        <h1 class="hero-title">Rekapitulasi Pembelian</h1>
        <p class="hero-sub">Filter dan pantau riwayat pengeluaran untuk pembelian bahan baku per bulan.</p>
    </div>
</section>

<div class="hero-actions" style="display: flex; justify-content: flex-end; width: 100%; margin-bottom: 20px;">
    <a href="{{route('rekap.export_pembelian_excel', request()->query()) }}" class="btn btn--success" style="display: inline-flex; align-items: center; gap: 10px; padding: 12px 24px; font-size: 16px; font-weight: 600;">
        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 15v2a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3v-2m-8 1V4m0 12-4-4m4 4 4-4"/>
        </svg>
        Export Excel
    </a>
</div>

<div class="grid">
    <section class="col-12 card">
        <!-- Form Filter Bulan -->
        <div class="card-head" style="margin-bottom: 20px; border-bottom: 1px solid #f3f4f6; padding-bottom: 15px;">
            <form action="{{ route('rekap.pembelian') }}" method="GET" style="display: flex; align-items: flex-end; gap: 15px;">
                <div class="field" style="margin-bottom: 0;">
                    <label class="field-label" style="font-size: 12px; margin-bottom: 5px;">Pilih Bulan & Tahun</label>
                    <input type="month" name="bulan" class="input" value="{{ $filterBulan ?? \Carbon\Carbon::now()->format('Y-m') }}" required style="width: auto; padding: 8px 12px;">
                </div>
                <button type="submit" class="btn btn--primary" style="display: inline-flex; align-items: center; gap: 6px; padding: 9px 16px;">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
                        <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3" />
                    </svg> Tampilkan Data
                </button>
                <a href="{{ route('rekap.pembelian') }}" class="btn btn--ghost" style="padding: 9px 16px;">Reset</a>
            </form>
        </div>

        <!-- Tabel Hasil Rekap Pembelian -->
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
                            <td style="text-align: right; color: var(--success); font-weight: 500;">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 30px; color: #6b7280;">
                                Tidak ada data pengeluaran/pembelian pada bulan yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <!-- Footer Tabel untuk Total Pengeluaran -->
                @if($pembelians->count() > 0)
                <tfoot>
                    <tr style="background-color: #f9fafb; font-weight: bold; font-size: 14px;">
                        <td colspan="5" style="text-align: right; padding: 16px 12px; color: #374151;">Total Pengeluaran Bulan Ini:</td>
                        <td style="text-align: right; padding: 16px 12px; color: var(--danger);">
                            Rp {{ number_format($pembelians->sum('subtotal'), 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </section>
</div>
@endsection
