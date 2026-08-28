@extends('layouts.app')

@section('content')
    <main class="content">
        <section class="hero">
            <div class="hero-text">
                <span class="eyebrow" id="heroDate">Thursday · April 23 · 2026</span>
                <h1 class="hero-title">
                    Welcome back, <span class="accent">{{ Auth::user()->name ?? 'Admin' }}!</span>
                </h1>
                <p class="hero-sub">
                    Halaman berisi ringkasan data dari seluruh informasi
                </p>
            </div>
        </section>
        <section class="kpi-grid" aria-label="Key metrics">

            <!-- KARTU 1: TOTAL PESANAN -->
            <article class="kpi-card c-success">
                <div class="kpi-top">
                    <div class="kpi-identity">
                        <div class="kpi-icon success">
                            <svg viewBox="0 0 24 24">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                        </div>
                        <div class="kpi-label">Total Pesanan</div>
                    </div>
                </div>
                <!-- Menampilkan data dari database -->
                <div class="kpi-value">{{ $preorders }}</div>
                <div class="kpi-compare">
                    <!-- Link menuju halaman pesanan -->
                    <a href="{{ route('preorders.index') }}"
                        style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 5px; font-weight: 600;">
                        <svg class="up" viewBox="0 0 24 24">
                            <path d="M7 17l10-10M7 7h10v10" />
                        </svg>
                        Lihat Selengkapnya &rarr;
                    </a>
                </div>
            </article>

            <!-- KARTU 2: TAHAP CUTTING -->
            <article class="kpi-card c-danger">
                <div class="kpi-top">
                    <div class="kpi-identity">
                        <div class="kpi-icon danger">
                            <svg viewBox="0 0 24 24">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                <path d="M14 2v6h6M8 13h8M8 17h8M8 9h2" />
                            </svg>
                        </div>
                        <div class="kpi-label">Antrean Cutting</div>
                    </div>
                </div>
                <!-- Menampilkan sisa antrean cutting -->
                <div class="kpi-value">{{ $cutting }}</div>
                <div class="kpi-compare">
                    <!-- Link menuju halaman cutting -->
                    <a href="{{ route('cutting.index') }}"
                        style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 5px; font-weight: 600;">
                        <svg class="down" viewBox="0 0 24 24">
                            <path d="M7 7l10 10M7 17h10V7" />
                        </svg>
                        Lihat Selengkapnya &rarr;
                    </a>
                </div>
            </article>

            <!-- KARTU 3: TAHAP JAHIT -->
            <article class="kpi-card c-purple">
                <div class="kpi-top">
                    <div class="kpi-identity">
                        <div class="kpi-icon purple">
                            <svg viewBox="0 0 24 24">
                                <circle cx="12" cy="8" r="4" />
                                <path d="M4 21c0-4.4 3.6-8 8-8s8 3.6 8 8" />
                            </svg>
                        </div>
                        <div class="kpi-label">Antrean Jahit</div>
                    </div>
                </div>
                <!-- Menampilkan sisa antrean jahit -->
                <div class="kpi-value">{{ $jahit }}</div>
                <div class="kpi-compare">
                    <!-- Link menuju halaman jahit -->
                    <a href="{{ route('jahit.index') }}"
                        style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 5px; font-weight: 600;">
                        <svg class="flat" viewBox="0 0 24 24">
                            <path d="M5 12h14" />
                        </svg>
                        Lihat Selengkapnya &rarr;
                    </a>
                </div>
            </article>

            <!-- KARTU 4: TAHAP FINISHING -->
            <article class="kpi-card c-primary">
                <div class="kpi-top">
                    <div class="kpi-identity">
                        <div class="kpi-icon primary">
                            <svg viewBox="0 0 24 24">
                                <path d="M12 20V10M18 20V4M6 20v-4" />
                            </svg>
                        </div>
                        <div class="kpi-label">Proses Finishing</div>
                    </div>
                </div>
                <!-- Menampilkan data finishing -->
                <div class="kpi-value">{{ $finishing }}</div>
                <div class="kpi-compare">
                    <!-- Link menuju halaman finishing -->
                    <a href="{{ route('finishing.index') }}"
                        style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 5px; font-weight: 600;">
                        <svg class="info" viewBox="0 0 24 24">
                            <path d="M5 12h14" />
                        </svg>
                        Lihat Selengkapnya &rarr;
                    </a>
                </div>
            </article>
        </section>

<!-- BUNGKUS UTAMA (FLEXBOX) -->
<div style="display: flex; gap: 20px; align-items: stretch;">

    <!-- TABEL KIRI: Pesanan Selesai -->
    <section class="card" style="flex: 1; margin-bottom: 0; display: flex; flex-direction: column;">
        <div class="card-head">
            <div class="card-title-wrap">
                <span class="eyebrow">Pencapaian Produksi</span>
                <h2 class="card-title">Pesanan Selesai</h2>
            </div>
        </div>
        <div class="sales-summary">
            <div class="sales-summary-label">
                <span class="eyebrow">Total Berhasil</span>
                <h4>Siap Dikirim / Diambil</h4>
            </div>
            <div class="sales-summary-total">{{ $totalSelesai }} Order</div>
        </div>

        <div style="flex: 1;">
            <table class="table" style="width: 100%; text-align: left;">
                <thead>
                    <tr>
                        <th style="padding-bottom: 10px;">Kode Order</th>
                        <th style="padding-bottom: 10px;">Konsumen</th>
                        <th style="padding-bottom: 10px; text-align: right;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pesananSelesai as $pesanan)
                        <tr>
                            <td class="cell-name" style="padding: 12px 0;">
                                <strong>{{ $pesanan->kode_order }}</strong>
                            </td>
                            <td style="padding: 12px 0;">
                                {{ $pesanan->nama_konsumen }}
                            </td>
                            <td style="padding: 12px 0; text-align: right;">
                                <span class="tag" style="background-color: #dcfce7; color: #16a34a; padding: 4px 10px; border-radius: 6px; font-weight: 600; font-size: 11px;">
                                    Selesai
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="text-align: center; padding: 30px; color: #6b7280; font-size: 13px;">
                                Belum ada pesanan yang mencapai target selesai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="sales-all" style="margin-top: 15px; text-align: center; border-top: 1px solid #e5e7eb; padding-top: 15px;">
            <a href="{{ route('preorders.index') }}" style="color: #2563eb; text-decoration: none; font-weight: 600;">
                Lihat semua pesanan
                <svg viewBox="0 0 24 24" style="width: 16px; height: 16px; display: inline-block; vertical-align: middle;">
                    <path d="M5 12h14M13 5l7 7-7 7" stroke="currentColor" stroke-width="2" fill="none"/>
                </svg>
            </a>
        </div>
    </section>

    <!-- TABEL KANAN: Peringatan Stok Habis -->
    <section class="card" style="flex: 1; margin-bottom: 0; display: flex; flex-direction: column;">
        <div class="card-head">
            <div class="card-title-wrap">
                <span class="eyebrow" style="color: var(--danger);">Peringatan Gudang</span>
                <h2 class="card-title">Stok Habis / Kosong</h2>
            </div>
        </div>
        <div class="sales-summary">
            <div class="sales-summary-label">
                <span class="eyebrow">Segera Restock</span>
                <h4>Material Dibutuhkan</h4>
            </div>
            <div class="sales-summary-total" style="color: var(--danger);">{{ $stokHabis->count() }} Item</div>
        </div>

        <div style="flex: 1;">
            <table class="table" style="width: 100%; text-align: left;">
                <thead>
                    <tr>
                        <th style="padding-bottom: 10px;">Nama Barang / Material</th>
                        <th style="padding-bottom: 10px;">Sisa Stok</th>
                        <th style="padding-bottom: 10px; text-align: right;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stokHabis as $stok)
                        <tr>
                            <td class="cell-name" style="padding: 12px 0;">
                                <strong>{{ $stok->nama_barang }}</strong>
                            </td>
                            <td style="padding: 12px 0;">
                                {{ rtrim(rtrim($stok->stok_akhir, '0'), '.') }} {{ $stok->satuan }}
                            </td>
                            <td style="padding: 12px 0; text-align: right;">
                                <span class="tag" style="background-color: #fee2e2; color: #dc2626; padding: 4px 10px; border-radius: 6px; font-weight: 600; font-size: 11px;">
                                    Habis
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="text-align: center; padding: 30px; color: #16a34a; font-size: 13px;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-check-circle" viewBox="0 0 16 16" style="margin-bottom: 10px; display: inline-block;">
                                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16" />
                                    <path d="m10.97 4.97-.02.022-3.473 4.425-2.093-2.094a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05" />
                                </svg><br>
                                Aman! Tidak ada stok material yang habis saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="sales-all" style="margin-top: 15px; text-align: center; border-top: 1px solid #e5e7eb; padding-top: 15px;">
            <a href="{{ route('stok.index') }}" style="color: #dc2626; text-decoration: none; font-weight: 600;">
                Kelola Gudang Stok
                <svg viewBox="0 0 24 24" style="width: 16px; height: 16px; display: inline-block; vertical-align: middle;">
                    <path d="M5 12h14M13 5l7 7-7 7" stroke="currentColor" stroke-width="2" fill="none"/>
                </svg>
            </a>
        </div>
    </section>

</div>
<!-- PENUTUP BUNGKUS UTAMA -->
        <section class="card" style="margin-top: 20px;">
            <div class="card-head">
                <div class="card-title-wrap">
                    <span class="eyebrow">Statistik Tahunan</span>
                    <h2 class="card-title">Kurva Pesanan Masuk ({{ date('Y') }})</h2>
                </div>
            </div>
            <div style="height: 320px; padding: 20px; width: 100%;">
                <canvas id="grafikPesanan"></canvas>
            </div>
        </section>
        </div>
        </div>
    </main>

    </div>
    <!-- SCRIPT UNTUK MERENDER GRAFIK -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('grafikPesanan').getContext('2d');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov',
                        'Des'
                    ],
                    datasets: [{
                        label: 'Total Pesanan (PO)',
                        data: @json($grafikData), // Data dari controller
                        borderColor: '#6366f1', // Warna garis (Indigo)
                        backgroundColor: 'rgba(99, 102, 241, 0.15)', // Warna isian transparan
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.4, // Membuat garis menjadi kurva/melengkung halus
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#6366f1',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.parsed.y + ' Pesanan';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1 // Agar angka di sumbu Y selalu bilangan bulat (1, 2, 3...)
                            },
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)',
                                drawBorder: false
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        });
    </script>
@endsection
