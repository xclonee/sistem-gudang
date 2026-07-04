<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BarangKeluarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barangKeluars = BarangKeluar::with(['barang', 'customer'])->latest()->get();
        return view('barang-keluar.index', compact('barangKeluars'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers = Customer::all();
        $barangs = Barang::all();
        return view('barang-keluar.create', compact('customers', 'barangs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'barang_id' => [
                'required',
                'exists:barangs,id',
                Rule::unique('barang_keluars')
                    ->where('customer_id', $request->customer_id)
                    ->where('tanggal_keluar', $request->tanggal_keluar)
            ],
            'jumlah' => 'required|integer|min:1',
            'harga_jual' => 'required|numeric|min:0',
            'tanggal_keluar' => 'required|date',
            'keterangan' => 'nullable|string',
        ], [
            'barang_id.unique' => 'Barang ini sudah ada untuk customer yang sama pada tanggal tersebut!'
        ]);

        // Cek stok cukup
        $barang = Barang::find($request->barang_id);
        if ($barang->stok < $request->jumlah) {
            return redirect()->back()->withErrors(['jumlah' => 'Stok barang tidak cukup. Stok tersedia: ' . $barang->stok]);
        }

        // Create barang keluar
        BarangKeluar::create($validated);

        // Update stok barang
        $barang->decrement('stok', $request->jumlah);

        return redirect('/barang-keluars')->with('success', 'Barang keluar berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $barangKeluar = BarangKeluar::findOrFail($id);
        $customers = Customer::all();
        $barangs = Barang::all();
        return view('barang-keluar.edit', compact('barangKeluar', 'customers', 'barangs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $barangKeluar = BarangKeluar::findOrFail($id);

        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'barang_id' => [
                'required',
                'exists:barangs,id',
                Rule::unique('barang_keluars')
                    ->where('customer_id', $request->customer_id)
                    ->where('tanggal_keluar', $request->tanggal_keluar)
                    ->ignore($barangKeluar->id)
            ],
            'jumlah' => 'required|integer|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'tanggal_keluar' => 'required|date',
            'keterangan' => 'nullable|string',
        ], [
            'barang_id.unique' => 'Barang ini sudah ada untuk customer yang sama pada tanggal tersebut!'
        ]);

        // Jika jumlah berubah, adjust stok barang
        if ($barangKeluar->jumlah != $request->jumlah) {
            $barang = Barang::find($barangKeluar->barang_id);
            $selisih = $barangKeluar->jumlah - $request->jumlah;
            
            // Jika jumlah baru lebih besar dari yang lama
            if ($selisih < 0 && $barang->stok < abs($selisih)) {
                return redirect()->back()->withErrors(['jumlah' => 'Stok barang tidak cukup!']);
            }
            
            $barang->increment('stok', $selisih);
        }

        $barangKeluar->update($validated);

        return redirect('/barang-keluars')->with('success', 'Barang keluar berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $barangKeluar = BarangKeluar::findOrFail($id);
        
        // Return stok barang
        $barang = Barang::find($barangKeluar->barang_id);
        $barang->increment('stok', $barangKeluar->jumlah);
        
        $barangKeluar->delete();

        return redirect('/barang-keluars')->with('success', 'Barang keluar berhasil dihapus!');
    }

    /**
     * Export barang keluar to Excel
     */
    public function export()
    {
        $barangKeluars = BarangKeluar::with(['barang', 'customer'])->get();

        // Create CSV content
        $output = fopen('php://output', 'w');
        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="Laporan_Barang_Keluar_' . date('Y-m-d_H-i-s') . '.xlsx"');
        
        // Add BOM for UTF-8 Excel
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Header
        fputcsv($output, ['No', 'Customer', 'Barang', 'Kode Barang', 'Jumlah', 'Satuan', 'Harga Jual', 'Total Harga', 'Tanggal Keluar', 'Keterangan']);
        
        // Data
        $no = 1;
        foreach ($barangKeluars as $item) {
            $totalHarga = $item->harga_jual * $item->jumlah;
            fputcsv($output, [
                $no++,
                $item->customer->nama ?? '-',
                $item->barang->nama_barang ?? '-',
                $item->barang->kode_barang ?? '-',
                $item->jumlah,
                $item->barang->satuan ?? 'pcs',
                number_format($item->harga_jual, 0, ',', '.'),
                number_format($totalHarga, 0, ',', '.'),
                date('d-m-Y', strtotime($item->tanggal_keluar)),
                $item->keterangan ?? '-'
            ]);
        }
        
        fclose($output);
        exit;
    }
}
