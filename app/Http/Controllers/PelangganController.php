<?php

namespace App\Http\Controllers;
use App\Models\Customers;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    /**
     * Menampilkan daftar pelanggan.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $customers = Customers::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                        ->orWhere('phone_number', 'like', '%' . $search . '%');
                });
            })
            ->latest() // Mengurutkan dari data yang terbaru
            ->paginate(5) // Membatasi 5 data per halaman
            ->withQueryString(); // Mempertahankan keyword pencarian saat pindah halaman

        return view('pelanggan.index', compact('customers', 'search'));
    }

    /**
     * Menampilkan form untuk membuat pelanggan baru.
     */
    public function create()
    {
        return view('pelanggan.create');
    }

    /**
     * Menyimpan data pelanggan baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'phone_number' => 'nullable|string',
        ]);

        Customers::create($request->all());

        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengubah data pelanggan.
     */
    public function edit($id)
    {
        $customer = Customers::findOrFail($id); // ambil data berdasarkan ID
        return view('pelanggan.edit', compact('customer')); // kirim ke view
    }

    /**
     * Memperbarui data pelanggan di database.
     */
    public function update(Request $request, $id)
    {
        // 1. Validasi data yang masuk
        $request->validate([
            'name' => 'required|string',
            'phone_number' => 'nullable|string',
        ]);

        // 2. Cari data pelanggan berdasarkan ID
        $customer = Customers::findOrFail($id);

        // 3. Update datanya
        $customer->update($request->all());

        // 4. Kembalikan ke halaman index dengan pesan sukses
        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    /**
     * Menghapus data pelanggan dari database.
     */
    public function destroy($id)
    {
        $customer = Customers::findOrFail($id);

        // PENCEGAHAN SUPER AMAN: Langsung cek ke tabel 'repair_orders' menggunakan Query Builder
        // Kita hitung apakah ada pesanan yang 'customer_id'-nya sama dengan ID pelanggan ini
        $jumlahPesanan = \Illuminate\Support\Facades\DB::table('repair_orders')
                            ->where('customer_id', $id)
                            ->count();

        // Jika hasilnya lebih dari 0, berarti pelanggan ini punya pesanan
        if ($jumlahPesanan > 0) {
            return redirect()->route('pelanggan.index')->with('error', 'Data pelanggan gagal dihapus karena masih terikat dengan riwayat pesanan perbaikan.');
        }

        // Jika hasilnya 0 (pelanggan baru), maka aman untuk dihapus
        $customer->delete();

        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil dihapus.');
    }
}