<?php

namespace App\Http\Controllers;

use App\Models\PreOrder;
use App\Exports\RekapPesananExport;
use Maatwebsite\Excel\Facades\Excel;

use Illuminate\Http\Request;

class PreOrderController extends Controller
{
   public function index(Request $request)
    {
        $query = PreOrder::query();

        // 1. Logika Search (Pencarian Kode atau Nama Konsumen)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode_order', 'like', "%{$search}%")
                  ->orWhere('nama_konsumen', 'like', "%{$search}%");
            });
        }

        // 2. Logika Filter Status
        if ($request->filled('status')) {
            $query->where('status_order', $request->status);
        }

        // 3. Logika Pagination (Tampilkan 10 data per halaman)
        // withQueryString() memastikan keyword pencarian tidak hilang saat pindah halaman
        $preorders = $query->latest()->paginate(10)->withQueryString();

        return view('preorders.index', compact('preorders'));
    }

    public function create()
    {
        // 1. Cari pesanan terakhir yang masuk ke database berdasarkan ID
        $lastOrder = \App\Models\PreOrder::latest('id')->first();

        // 2. Tentukan angka ID selanjutnya
        if ($lastOrder) {
            $nextId = $lastOrder->id + 1; // Jika sudah ada data, tambah 1 dari ID terakhir
        } else {
            $nextId = 1; // Jika database masih kosong sama sekali
        }

        // 3. Format angka menjadi 4 digit (contoh: 1 menjadi 0001)
        // STR_PAD_LEFT akan mengisi angka 0 di sebelah kiri jika digit kurang dari 4
        $kode_otomatis = 'PO' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

        // 4. Kirim variabel kode otomatis tersebut ke halaman form create
        return view('preorders.create', compact('kode_otomatis'));

        // return view('preorders.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_order'     => 'required|string|max:50|unique:pre_orders,kode_order',
            'nama_konsumen'  => 'required|string|max:255',
            'nama_barang'    => 'required|string|max:255',
            'jumlah_barang'  => 'required|integer|min:1',
            'tanggal_terima' => 'required|date',
            'deadline'       => 'required|date|after_or_equal:tanggal_terima',
            'keterangan_size' => 'nullable|string',
            'status_order'   => 'required|in:Pending,Proses,Selesai,Batal',
        ], [
            'kode_order.unique'          => 'Kode order sudah terdaftar.',
            'deadline.after_or_equal'    => 'Deadline tidak boleh lebih awal dari tanggal terima.',
            'jumlah_barang.min'          => 'Jumlah barang minimal 1 pcs.',
        ]);


        PreOrder::create($validated);

        return redirect()->route('preorders.index')
                         ->with('success', 'Data Pre-Order berhasil ditambahkan!');
    }

    public function show(PreOrder $preorder)
    {
        return view('preorders.show', compact('preorder'));
    }

    public function edit(PreOrder $preorder)
    {
        return view('preorders.edit', compact('preorder'));
    }

    public function update(Request $request, PreOrder $preorder)
    {
        // 1. Validasi Input saat Edit
        $validated = $request->validate([
            // 'kode_order'     => 'required|string|max:50|unique:pre_orders,kode_order,' . $preorder->id,
            // 'nama_konsumen'  => 'required|string|max:255',
            // 'nama_barang'    => 'required|string|max:255',
            // 'jumlah_barang'  => 'required|integer|min:1',
            // 'tanggal_terima' => 'required|date',
            // 'deadline'       => 'required|date|after_or_equal:tanggal_terima',
            'status_order'   => 'required|in:Pending,Proses,Selesai,Batal',
        ]);

        // 2. Update Data
        $preorder->update($validated);

        // 3. Redirect ke halaman index
        return redirect()->route('preorders.index')
                         ->with('success', 'Data Pre-Order berhasil diperbarui!');
    }


    public function destroy(PreOrder $preorder)
    {
        $preorder->delete();
        return redirect()->route('preorders.index')
                         ->with('success', 'Data Pre-Order berhasil dihapus!');
    }

    public function exportSemuaExcel()
    {
        // Kita panggil class Export TANPA mengirim variabel bulan.
        // Sistem otomatis akan menarik 100% data keseluruhan.
        return Excel::download(new RekapPesananExport(), 'Master_Data_Semua_Pesanan.xlsx');
    }
}
